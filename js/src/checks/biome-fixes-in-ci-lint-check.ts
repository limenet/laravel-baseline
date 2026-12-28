import { findNodeAtLocation } from 'jsonc-parser'
import { policy } from '../policy.js'
import { parseJsonc } from '../support/jsonc.js'
import { type CheckResult, FixableCheck } from './check.js'

const FILE = 'package.json'

/** Arguments of a single command: no shell operator or substitution. */
const ARGUMENTS = '((?:\\s+[^\\s;&|<>()$`]+)*)'

/** Biome as a command or a path to it, but not `biome.json`. */
const MENTIONS_BIOME = /\bbiome\b(?!\.)/

const DIRECT = new RegExp(`^biome\\s+(?:ci|check)${ARGUMENTS}$`)

/**
 * The `ci-lint` npm script must let Biome fix what it can on a developer's
 * machine and only report in CI. A plain `biome ci` never fixes anything; a
 * plain `biome check --write` fixes CI's own checkout, passes, and throws the
 * fixes away, so unformatted code gets through.
 *
 * A project that does not install Biome is none of this check's business.
 *
 * The fix rewrites a Biome command that stands on its own between `&&`, keeping
 * its paths and the rest of the script. Anything else — other options, which
 * `biome ci` may not accept, or a detour through another npm script — is only
 * reported. It edits the one string in place, because re-encoding package.json
 * would fight Biome over its formatting.
 */
export class BiomeFixesInCiLintCheck extends FixableCheck {
    static override readonly checkName = 'biomeFixesInCiLint'

    fix(dry = false): CheckResult {
        const contents = this.project.read(FILE)

        if (contents === null) {
            return 'pass'
        }

        const root = parseJsonc(contents)

        if (root?.type !== 'object') {
            this.comment(`${FILE} is not valid JSON`)

            return 'fail'
        }

        const name = policy().string('biome.package')

        if (
            findNodeAtLocation(root, ['dependencies', name]) === undefined &&
            findNodeAtLocation(root, ['devDependencies', name]) === undefined
        ) {
            return 'pass'
        }

        const node = findNodeAtLocation(root, ['scripts', 'ci-lint'])
        const script = typeof node?.value === 'string' ? node.value : ''

        if (isStandard(script)) {
            return 'pass'
        }

        const fixed = rewrite(script)
        const advice = fixed !== null ? `change it to "${fixed}"` : `run Biome in it as "${conditional('')}"`

        this.comment(`The ci-lint script in ${FILE} ${problem(script)}: ${advice}`)

        if (dry || fixed === null || node === undefined) {
            return 'fail'
        }

        this.project.write(
            FILE,
            contents.slice(0, node.offset) +
                JSON.stringify(fixed) +
                contents.slice(node.offset + node.length),
        )

        return this.fix(true)
    }
}

/** Whether the script holds the conditional and runs Biome nowhere else. */
function isStandard(script: string): boolean {
    const pattern = new RegExp(
        '(?<![\\w-])if\\s+\\[\\s+"\\$CI"\\s+=\\s+(?:true|"true")\\s+\\]\\s*;\\s*then\\s+' +
            `${command('biome.ciLint.check')}${ARGUMENTS}` +
            '\\s*;\\s*else\\s+' +
            `${command('biome.ciLint.fix')}${ARGUMENTS}` +
            '\\s*;\\s*fi\\b',
    )

    return pattern.test(script) && !MENTIONS_BIOME.test(script.replace(pattern, ''))
}

/**
 * The script with its only Biome command made conditional, or null when that
 * cannot be done safely.
 */
function rewrite(script: string): string | null {
    const segments = script.split('&&')
    const running = segments.filter((segment) => MENTIONS_BIOME.test(segment))
    const [segment] = running

    if (segment === undefined || running.length !== 1) {
        return null
    }

    const args = directArguments(segment)

    if (args === null) {
        return null
    }

    const paths = args.replace(/\s+--(?:write|fix)(?=\s|$)/g, '')

    if (/\s-/.test(paths)) {
        return null
    }

    // A function, not a replacement string: "$CI" must not be read as a pattern.
    segments[segments.indexOf(segment)] = segment.replace(segment.trim(), () => conditional(paths))

    return segments.join('&&')
}

function problem(script: string): string {
    if (!MENTIONS_BIOME.test(script)) {
        return 'does not run Biome directly'
    }

    for (const segment of script.split('&&')) {
        const args = directArguments(segment)

        if (args !== null) {
            return /\s--(?:write|fix)(?=\s|$)/.test(args)
                ? 'lets Biome fix files in CI too, where the fixes are discarded and the job passes'
                : 'only reports Biome issues instead of fixing them locally'
        }
    }

    return 'does not run Biome in the standard form'
}

/**
 * What a script segment passes to `biome ci` or `biome check`, or null when the
 * segment is anything but that one command.
 */
function directArguments(segment: string): string | null {
    return DIRECT.exec(segment.trim())?.[1] ?? null
}

/** `paths` includes the leading space, or is empty. */
function conditional(paths: string): string {
    const check = policy().string('biome.ciLint.check')
    const fix = policy().string('biome.ciLint.fix')

    return `if [ "$CI" = true ]; then ${check}${paths}; else ${fix}${paths}; fi`
}

/** A policy command as a pattern that tolerates extra whitespace. */
function command(key: string): string {
    return policy()
        .string(key)
        .replace(/[.*+?^${}()|[\]\\]/g, '\\$&')
        .replaceAll(' ', '\\s+')
}
