import semver from 'semver'
import type { Project } from '../project.js'

/**
 * One value in the "overrides" of a package.json, with what package-lock.json
 * says about the package it targets.
 */
export interface NpmOverride {
    /** The keys leading to the value, a trailing "." included. */
    keys: string[]
    value: string
    /** The affected dependents with the range each declares, e.g. "vite ^4.43.0". */
    dependents: string[]
    /** The versions those dependents resolve to. */
    installed: string[]
    obsolete: boolean
}

type Json = Record<string, unknown>

const DEPENDENCY_TYPES = ['dependencies', 'devDependencies', 'optionalDependencies', 'peerDependencies']

/**
 * The project's "overrides", empty without a package.json. They never reach a
 * package's consumers: npm reads them from the root project only.
 */
export function npmOverrides(project: Project): NpmOverrides {
    return new NpmOverrides(project.readJson<Json>('package.json') ?? {}, readLock(project))
}

/** Null when there is nothing to go by; a lock file npm cannot read either proves nothing. */
function readLock(project: Project): Json | null {
    try {
        return project.readJson<Json>('package-lock.json')
    } catch {
        return null
    }
}

export function describeOverride({ keys, value }: NpmOverride): string {
    return `${keys.filter((key) => key !== '.').join(' > ')}: ${value}`
}

/**
 * Sorts the "overrides" of a package.json by whether they still do anything.
 * package-lock.json keeps the range every dependent declares, untouched by the
 * override, so it tells what npm would pick without it:
 *
 * - obsolete: every dependent would get a version the override allows anyway,
 *   or nothing depends on the package any more;
 * - unresolved: it still forces or holds back a version, or the lock file
 *   cannot tell.
 *
 * Mirrors src/Support/NpmOverrides.php; change both.
 */
export class NpmOverrides {
    private readonly overrides: NpmOverride[]

    /** Lock file location => entry. */
    private readonly packages: Map<string, Json>

    constructor(
        private readonly packageJson: Json,
        lock: Json | null,
    ) {
        this.packages = new Map(
            Object.entries(object(lock?.packages)).filter((entry): entry is [string, Json] =>
                isObject(entry[1]),
            ),
        )

        const entries = flatten(packageJson.overrides)
        const targets = entries.map(([keys]) => packageName(targetKey(keys)))

        this.overrides = entries.map(([keys, value], index) =>
            // With several overrides for one package, dropping the redundant one
            // can hand its dependents to another.
            this.examine(keys, value, targets.filter((name) => name === targets[index]).length === 1),
        )
    }

    obsolete(): NpmOverride[] {
        return this.overrides.filter((override) => override.obsolete)
    }

    unresolved(): NpmOverride[] {
        return this.overrides.filter((override) => !override.obsolete)
    }

    /** The package.json without the obsolete overrides, nor any object they leave empty. */
    withoutObsolete(): Json {
        return this.obsolete().reduce<Json>(
            (data, { keys }) => without(data, ['overrides', ...keys]),
            this.packageJson,
        )
    }

    private examine(keys: string[], value: string, isOnlyOne: boolean): NpmOverride {
        const path = keys.filter((key) => key !== '.').map(packageName)
        const target = path.pop() ?? ''
        const allowed = parseRange(this.resolveReference(value))
        const hasSelector = keys.some((key) => packageName(key) !== key)

        let obsolete = this.packages.size > 0 && isOnlyOne && !hasSelector && allowed !== null
        const dependents = new Set<string>()
        const installed = new Set<string>()

        for (const location of this.scope(path)) {
            for (const { range, isOptionalPeer } of this.declaredRanges(location, target)) {
                const resolved = this.resolve(location, target)

                if (resolved === null && isOptionalPeer) {
                    continue
                }

                const version = resolved === null ? undefined : this.packages.get(resolved)?.version

                dependents.add(`${label(location)} ${range}`)

                if (typeof version === 'string') {
                    installed.add(version)
                }

                obsolete =
                    obsolete &&
                    allowed !== null &&
                    isRedundant(range, typeof version === 'string' ? version : null, allowed)
            }
        }

        return { keys, value, dependents: [...dependents], installed: [...installed], obsolete }
    }

    /** `$name` stands for whatever range the project itself declares for it. */
    private resolveReference(value: string): string {
        if (!value.startsWith('$')) {
            return value
        }

        for (const type of DEPENDENCY_TYPES) {
            const range = object(this.packageJson[type])[value.slice(1)]

            if (typeof range === 'string') {
                return range
            }
        }

        return value
    }

    /**
     * The lock file entries an override applies to: all of them at the top
     * level, and below a parent every direct or indirect dependency of it.
     */
    private scope(parents: string[]): string[] {
        return parents.reduce(
            (scope, parent) =>
                this.reachableFrom(
                    scope.filter((location) => `/${location}`.endsWith(`/node_modules/${parent}`)),
                ),
            [...this.packages.keys()],
        )
    }

    private reachableFrom(locations: string[]): string[] {
        const seen = new Set(locations.map((location) => this.followLink(location)))

        // A Set iterates over what is added to it along the way.
        for (const location of seen) {
            for (const type of DEPENDENCY_TYPES) {
                for (const name of Object.keys(object(this.packages.get(location)?.[type]))) {
                    const resolved = this.resolve(location, name)

                    if (resolved !== null) {
                        seen.add(resolved)
                    }
                }
            }
        }

        return [...seen]
    }

    private declaredRanges(
        location: string,
        target: string,
    ): Array<{ range: string; isOptionalPeer: boolean }> {
        const entry = this.packages.get(location) ?? {}

        return DEPENDENCY_TYPES.flatMap((type) => {
            const range = object(entry[type])[target]
            const isOptionalPeer =
                type === 'peerDependencies' &&
                object(object(entry.peerDependenciesMeta)[target]).optional === true

            return typeof range === 'string' ? [{ range, isOptionalPeer }] : []
        })
    }

    /** Where Node would find a package from a location: the closest node_modules, walking up. */
    private resolve(from: string, target: string): string | null {
        let location = from

        while (true) {
            const candidate = `${location === '' ? '' : `${location}/`}node_modules/${target}`

            if (this.packages.has(candidate)) {
                return this.followLink(candidate)
            }

            if (location === '') {
                return null
            }

            location = location.slice(0, Math.max(0, location.lastIndexOf('/')))
        }
    }

    /** A workspace is a link in node_modules to the entry holding its data. */
    private followLink(location: string): string {
        const { link, resolved } = this.packages.get(location) ?? {}

        return link === true && typeof resolved === 'string' && this.packages.has(resolved)
            ? resolved
            : location
    }
}

/**
 * Whether a dependent would get a version the override allows without it. npm
 * keeps an installed version that satisfies the range and only ever moves up
 * from there; otherwise it can pick anything in the range.
 */
function isRedundant(range: string, installed: string | null, allowed: string): boolean {
    let wanted = parseRange(range)

    if (wanted === null) {
        return false
    }

    if (installed !== null && semver.satisfies(installed, wanted)) {
        wanted = wanted
            .split('||')
            .map((set) => `${set} >=${installed}`)
            .join('||')
    }

    return semver.subset(wanted, allowed)
}

/**
 * Null for anything that is not a semver range. `<8.0.0` becomes the `<8.0.0-0`
 * that `^7.0.0` expands to: npm installs no 8.0.0 prerelease for either, but
 * semver.subset() tells them apart.
 */
function parseRange(range: string): string | null {
    return semver.validRange(range)?.replace(/<(\d+\.\d+\.\d+)(?![-.\w])/g, '<$1-0') ?? null
}

function flatten(overrides: unknown, parents: string[] = []): Array<[string[], string]> {
    return Object.entries(object(overrides)).flatMap(([key, value]): Array<[string[], string]> => {
        const keys = [...parents, key]

        if (typeof value === 'string') {
            return keys.length === 1 && key === '.' ? [] : [[keys, value]]
        }

        return flatten(value, keys)
    })
}

function without(data: Json, [key = '', ...rest]: string[]): Json {
    const { [key]: child, ...others } = data
    const remaining = rest.length === 0 ? {} : without(object(child), rest)

    // Spreading over the original keeps the order of the keys.
    return Object.keys(remaining).length === 0 ? others : { ...data, [key]: remaining }
}

/** The key naming the overridden package: "." stands for the one above it. */
function targetKey(keys: string[]): string {
    return keys.filter((key) => key !== '.').at(-1) ?? ''
}

/** A key without its version selector: `foo@^1` => `foo`. */
function packageName(key: string): string {
    return key.replace(/(?<!^)@.*$/, '')
}

function label(location: string): string {
    return location === '' ? 'this project' : (location.split('node_modules/').at(-1) ?? location)
}

function isObject(value: unknown): value is Json {
    return typeof value === 'object' && value !== null && !Array.isArray(value)
}

function object(value: unknown): Json {
    return isObject(value) ? value : {}
}
