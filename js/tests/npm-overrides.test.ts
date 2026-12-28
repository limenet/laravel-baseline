import { mkdtempSync } from 'node:fs'
import { tmpdir } from 'node:os'
import { join } from 'node:path'
import { expect, it } from 'vitest'
import { CommentCollector } from '../src/checks/check.js'
import { DoesNotHaveObsoleteNpmOverridesCheck } from '../src/checks/does-not-have-obsolete-npm-overrides-check.js'
import { ReviewsNpmOverridesCheck } from '../src/checks/reviews-npm-overrides-check.js'
import { Project } from '../src/project.js'
import { recordRun } from '../src/state.js'
import { describeOverride, NpmOverrides } from '../src/support/npm-overrides.js'

interface Case {
    name: string
    overrides: Record<string, unknown>
    packages: Record<string, Record<string, unknown>> | null
    obsolete: string[]
    unresolved: string[]
}

// Mirrored by tests/Support/NpmOverridesTest.php: a case added here belongs there too.
const cases: Case[] = [
    {
        name: 'floor every dependent has caught up with',
        overrides: { undici: '^7.29.1' },
        packages: {
            '': { devDependencies: { cheerio: '^1.0.0', 'release-it': '^21.0.0' } },
            'node_modules/cheerio': { version: '1.2.0', dependencies: { undici: '^7.19.0' } },
            'node_modules/release-it': { version: '21.1.2', dependencies: { undici: '7.30.2' } },
            'node_modules/undici': { version: '7.30.5' },
        },
        obsolete: ['undici: ^7.29.1'],
        unresolved: [],
    },
    {
        name: 'nested overrides, one caught up and one for an indirect dependency still forced',
        overrides: { 'release-it': { undici: '^7.29.1', 'basic-ftp': '^6.2.1' } },
        packages: {
            '': {},
            'node_modules/release-it': {
                version: '20.0.0',
                dependencies: { undici: '7.29.1', 'proxy-agent': '^6.0.0' },
            },
            'node_modules/release-it/node_modules/undici': { version: '7.30.1' },
            'node_modules/undici': { version: '8.12.2' },
            'node_modules/jsdom': { version: '29.0.0', dependencies: { undici: '^8.12.1' } },
            'node_modules/proxy-agent': { version: '6.5.0', dependencies: { 'get-uri': '^6.0.0' } },
            'node_modules/get-uri': { version: '6.0.4', dependencies: { 'basic-ftp': '^5.3.1' } },
            'node_modules/basic-ftp': { version: '6.2.3' },
        },
        obsolete: ['release-it > undici: ^7.29.1'],
        unresolved: ['release-it > basic-ftp: ^6.2.1'],
    },
    {
        name: 'the same floor at the top level reaches a dependent outside it',
        overrides: { undici: '^7.29.1' },
        packages: {
            '': {},
            'node_modules/release-it': {
                version: '20.0.0',
                dependencies: { undici: '7.29.1', 'proxy-agent': '^6.0.0' },
            },
            'node_modules/release-it/node_modules/undici': { version: '7.30.1' },
            'node_modules/undici': { version: '8.12.2' },
            'node_modules/jsdom': { version: '29.0.0', dependencies: { undici: '^8.12.1' } },
            'node_modules/proxy-agent': { version: '6.5.0', dependencies: { 'get-uri': '^6.0.0' } },
            'node_modules/get-uri': { version: '6.0.4', dependencies: { 'basic-ftp': '^5.3.1' } },
            'node_modules/basic-ftp': { version: '6.2.3' },
        },
        obsolete: [],
        unresolved: ['undici: ^7.29.1'],
    },
    {
        name: 'forced major',
        overrides: { dep: '^11.1.1' },
        packages: {
            '': {},
            'node_modules/parent': { version: '1.0.0', dependencies: { dep: '^7.0.3' } },
            'node_modules/dep': { version: '11.1.1' },
        },
        obsolete: [],
        unresolved: ['dep: ^11.1.1'],
    },
    {
        name: 'pin holding back newer releases',
        overrides: { dep: '4.63.6' },
        packages: {
            '': {},
            'node_modules/parent': { version: '1.0.0', dependencies: { dep: '^4.43.0' } },
            'node_modules/dep': { version: '4.63.6' },
        },
        obsolete: [],
        unresolved: ['dep: 4.63.6'],
    },
    {
        name: 'pin the dependent now shares',
        overrides: { dep: '4.63.6' },
        packages: {
            '': {},
            'node_modules/parent': { version: '1.0.0', dependencies: { dep: '4.63.6' } },
            'node_modules/dep': { version: '4.63.6' },
        },
        obsolete: ['dep: 4.63.6'],
        unresolved: [],
    },
    {
        name: 'cap below what the dependent allows',
        overrides: { dep: '^7.0.0' },
        packages: {
            '': {},
            'node_modules/parent': { version: '1.0.0', dependencies: { dep: '>=6' } },
            'node_modules/dep': { version: '7.2.0' },
        },
        obsolete: [],
        unresolved: ['dep: ^7.0.0'],
    },
    {
        name: 'cap the dependent now shares',
        overrides: { dep: '^7.0.0' },
        packages: {
            '': {},
            'node_modules/parent': { version: '1.0.0', dependencies: { dep: '>=6.0.0 <8.0.0' } },
            'node_modules/dep': { version: '7.2.0' },
        },
        obsolete: ['dep: ^7.0.0'],
        unresolved: [],
    },
    {
        name: 'one of two alternatives is outside the override',
        overrides: { dep: '^7.1.0' },
        packages: {
            '': {},
            'node_modules/parent': { version: '1.0.0', dependencies: { dep: '^7.0.0 || ^8.0.0' } },
            'node_modules/dep': { version: '7.2.0' },
        },
        obsolete: [],
        unresolved: ['dep: ^7.1.0'],
    },
    {
        name: 'tilde on a partial version stops at the next minor',
        overrides: { dep: '~1.2.0' },
        packages: {
            '': {},
            'node_modules/parent': { version: '1.0.0', dependencies: { dep: '~1.2' } },
            'node_modules/dep': { version: '1.2.5' },
        },
        obsolete: ['dep: ~1.2.0'],
        unresolved: [],
    },
    {
        name: 'scoped nested override lifting a peer range',
        overrides: { '@fortawesome/vue-fontawesome': { '@fortawesome/fontawesome-svg-core': '^7.3.1' } },
        packages: {
            '': {
                devDependencies: {
                    '@fortawesome/fontawesome-svg-core': '^7.3.1',
                    '@fortawesome/vue-fontawesome': '^2.0.10',
                },
            },
            'node_modules/@fortawesome/vue-fontawesome': {
                version: '2.0.10',
                peerDependencies: { '@fortawesome/fontawesome-svg-core': '~1 || ~6' },
            },
            'node_modules/@fortawesome/fontawesome-svg-core': { version: '7.3.1' },
        },
        obsolete: [],
        unresolved: ['@fortawesome/vue-fontawesome > @fortawesome/fontawesome-svg-core: ^7.3.1'],
    },
    {
        name: 'nothing depends on the package',
        overrides: { gone: '^2.0.0' },
        packages: {
            '': {},
            'node_modules/parent': { version: '1.0.0', dependencies: { dep: '^1.0.0' } },
            'node_modules/dep': { version: '1.0.0' },
        },
        obsolete: ['gone: ^2.0.0'],
        unresolved: [],
    },
    {
        name: 'the parent of a nested override is gone',
        overrides: { gone: { dep: '^2.0.0' } },
        packages: {
            '': {},
            'node_modules/parent': { version: '1.0.0', dependencies: { dep: '^1.0.0' } },
            'node_modules/dep': { version: '1.0.0' },
        },
        obsolete: ['gone > dep: ^2.0.0'],
        unresolved: [],
    },
    {
        name: 'optional peer that is not installed',
        overrides: { dep: '^2.0.0' },
        packages: {
            '': {},
            'node_modules/parent': {
                version: '1.0.0',
                peerDependencies: { dep: '^1.0.0' },
                peerDependenciesMeta: { dep: { optional: true } },
            },
        },
        obsolete: ['dep: ^2.0.0'],
        unresolved: [],
    },
    {
        name: 'dependency that is not installed',
        overrides: { dep: '^2.0.0' },
        packages: {
            '': {},
            'node_modules/parent': { version: '1.0.0', optionalDependencies: { dep: '^1.0.0' } },
        },
        obsolete: [],
        unresolved: ['dep: ^2.0.0'],
    },
    {
        name: 'dot key next to a nested override',
        overrides: { parent: { '.': '^1.0.0', dep: '^2.0.0' } },
        packages: {
            '': { dependencies: { parent: '^1.0.0' } },
            'node_modules/parent': { version: '1.0.0', dependencies: { dep: '^1.0.0' } },
            'node_modules/dep': { version: '2.0.0' },
        },
        obsolete: ['parent: ^1.0.0'],
        unresolved: ['parent > dep: ^2.0.0'],
    },
    {
        name: "reference to the project's own range, still forcing",
        overrides: { dep: '$dep' },
        packages: {
            '': { dependencies: { dep: '^2.0.0' } },
            'node_modules/parent': { version: '1.0.0', dependencies: { dep: '^1.0.0' } },
            'node_modules/dep': { version: '2.0.0' },
        },
        obsolete: [],
        unresolved: ['dep: $dep'],
    },
    {
        name: "reference to the project's own range, caught up",
        overrides: { dep: '$dep' },
        packages: {
            '': { dependencies: { dep: '^2.0.0' } },
            'node_modules/parent': { version: '1.0.0', dependencies: { dep: '^2.0.0' } },
            'node_modules/dep': { version: '2.0.0' },
        },
        obsolete: ['dep: $dep'],
        unresolved: [],
    },
    {
        name: 'reference to a package the project does not declare',
        overrides: { dep: '$other' },
        packages: {
            '': {},
            'node_modules/parent': { version: '1.0.0', dependencies: { dep: '^1.0.0' } },
            'node_modules/dep': { version: '1.0.0' },
        },
        obsolete: [],
        unresolved: ['dep: $other'],
    },
    {
        name: 'dependent in a workspace',
        overrides: { dep: '^2.0.0' },
        packages: {
            '': { workspaces: ['packages/*'] },
            'node_modules/app': { resolved: 'packages/app', link: true },
            'packages/app': { version: '1.0.0', devDependencies: { dep: '^1.0.0' } },
            'node_modules/dep': { version: '2.0.0' },
        },
        obsolete: [],
        unresolved: ['dep: ^2.0.0'],
    },
    {
        name: 'nested below a workspace',
        overrides: { app: { dep: '^2.0.0' } },
        packages: {
            '': { workspaces: ['packages/*'] },
            'node_modules/app': { resolved: 'packages/app', link: true },
            'packages/app': { version: '1.0.0', dependencies: { dep: '^1.0.0' } },
            'node_modules/dep': { version: '2.0.0' },
        },
        obsolete: [],
        unresolved: ['app > dep: ^2.0.0'],
    },
    {
        name: 'version selector',
        overrides: { 'dep@^1': '^1.0.0' },
        packages: {
            '': {},
            'node_modules/parent': { version: '1.0.0', dependencies: { dep: '^1.0.0' } },
            'node_modules/dep': { version: '1.0.0' },
        },
        obsolete: [],
        unresolved: ['dep@^1: ^1.0.0'],
    },
    {
        name: 'several overrides for one package',
        overrides: { dep: '^1.0.0', parent: { dep: '^1.0.0' } },
        packages: {
            '': {},
            'node_modules/parent': { version: '1.0.0', dependencies: { dep: '^1.0.0' } },
            'node_modules/dep': { version: '1.0.0' },
        },
        obsolete: [],
        unresolved: ['dep: ^1.0.0', 'parent > dep: ^1.0.0'],
    },
    {
        name: 'alias as the value',
        overrides: { dep: 'npm:fork@^1.0.0' },
        packages: {
            '': {},
            'node_modules/parent': { version: '1.0.0', dependencies: { dep: '^1.0.0' } },
            'node_modules/dep': { version: '1.0.0' },
        },
        obsolete: [],
        unresolved: ['dep: npm:fork@^1.0.0'],
    },
    {
        name: 'dependent asking for a git reference',
        overrides: { dep: '^1.0.0' },
        packages: {
            '': {},
            'node_modules/parent': { version: '1.0.0', dependencies: { dep: 'github:acme/dep' } },
            'node_modules/dep': { version: '1.0.0' },
        },
        obsolete: [],
        unresolved: ['dep: ^1.0.0'],
    },
    {
        name: 'lock file without packages',
        overrides: { dep: '^1.0.0' },
        packages: null,
        obsolete: [],
        unresolved: ['dep: ^1.0.0'],
    },
]

it.each(cases)(
    'sorts an override by whether npm would do the same without it: $name',
    ({ overrides, packages, obsolete, unresolved }) => {
        const sorted = new NpmOverrides(
            { ...packages?.[''], overrides },
            packages === null ? { lockfileVersion: 1 } : { packages },
        )

        expect(sorted.obsolete().map(describeOverride)).toStrictEqual(obsolete)
        expect(sorted.unresolved().map(describeOverride)).toStrictEqual(unresolved)
    },
)

it('judges nothing without a lock file', () => {
    expect(new NpmOverrides({ overrides: { dep: '^1.0.0' } }, null).obsolete()).toStrictEqual([])
})

it.each([{}, { overrides: {} }, { overrides: 'nonsense' }])('has nothing to sort in %j', (packageJson) => {
    const overrides = new NpmOverrides(packageJson, { packages: { '': {} } })

    expect(overrides.obsolete()).toStrictEqual([])
    expect(overrides.unresolved()).toStrictEqual([])
})

it('removes the obsolete overrides and the objects they leave empty', () => {
    const overrides = new NpmOverrides(
        {
            name: 'app',
            overrides: { gone: { a: '1.0.0', deeper: { b: '1.0.0' } }, dep: '^2.0.0' },
            private: true,
        },
        {
            packages: {
                '': {},
                'node_modules/parent': { version: '1.0.0', dependencies: { dep: '^1.0.0' } },
            },
        },
    )

    expect(JSON.stringify(overrides.withoutObsolete())).toBe(
        '{"name":"app","overrides":{"dep":"^2.0.0"},"private":true}',
    )
})

function scratch(overrides?: Record<string, unknown>, lock?: string): Project {
    const project = Project.at(mkdtempSync(join(tmpdir(), 'baseline-overrides-')))

    if (overrides !== undefined) {
        project.writeJson('package.json', { overrides })
        project.write(
            'package-lock.json',
            lock ??
                JSON.stringify({
                    packages: {
                        '': {},
                        'node_modules/vite': { version: '7.0.0', dependencies: { rollup: '^4.43.0' } },
                        'node_modules/rollup': { version: '4.63.6' },
                    },
                }),
        )
    }

    return project
}

it('names the obsolete entry and why it is', () => {
    const comments = new CommentCollector()

    expect(new DoesNotHaveObsoleteNpmOverridesCheck(scratch({ rollup: '^4.50.0' }), comments).check()).toBe(
        'fail',
    )
    expect(comments.all()).toStrictEqual([
        'Obsolete override in package.json: Remove "rollup: ^4.50.0" from the "overrides" section, npm picks an allowed version without it: vite ^4.43.0 (run `npm install` afterward to sync package-lock.json)',
    ])
})

it.each([
    ['no package.json', scratch()],
    ['a lock file that is not valid JSON', scratch({ rollup: '^4.50.0' }, '<<<<<<< HEAD')],
])('does not judge a project with %s', (_, project) => {
    expect(new DoesNotHaveObsoleteNpmOverridesCheck(project, new CommentCollector()).check()).toBe('pass')
})

it.each([
    ['no package.json', undefined, false],
    ['an obsolete override', { rollup: '^4.50.0' }, false],
    ['a pin', { rollup: '4.63.6' }, true],
])('asks for a review only while an override is unresolved: %s', (_, overrides, expected) => {
    expect(new ReviewsNpmOverridesCheck(scratch(overrides), new CommentCollector()).isApplicable()).toBe(
        expected,
    )
})

it.each([
    [13, 'pass'],
    [15, 'fail'],
])('lets a review stand for 14 days: %i days ago', (daysAgo, expected) => {
    const project = scratch({ rollup: '4.63.6' })

    recordRun(project, 'reviewsNpmOverrides', new Date(Date.now() - daysAgo * 86_400_000))

    expect(new ReviewsNpmOverridesCheck(project, new CommentCollector()).check()).toBe(expected)
})

it('lists the overrides to review with what they override', () => {
    const prompt = new ReviewsNpmOverridesCheck(
        scratch({ rollup: '4.63.6', gone: 'npm:fork@1.0.0' }),
        new CommentCollector(),
    ).promptDescription()

    expect(prompt).toContain('  - rollup: 4.63.6 (installed: 4.63.6; wanted by: vite ^4.43.0)')
    expect(prompt).toContain('  - gone: npm:fork@1.0.0 (not in package-lock.json)')
})
