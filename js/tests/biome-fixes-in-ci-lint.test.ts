import { mkdtempSync } from 'node:fs'
import { tmpdir } from 'node:os'
import { join } from 'node:path'
import { expect, it } from 'vitest'
import { BiomeFixesInCiLintCheck } from '../src/checks/biome-fixes-in-ci-lint-check.js'
import { CommentCollector } from '../src/checks/check.js'
import { Project } from '../src/project.js'

const CONDITIONAL = 'if [ "$CI" = true ]; then biome ci; else biome check --write; fi'

function withPackage(contents: string | null): Project {
    const project = Project.at(mkdtempSync(join(tmpdir(), 'baseline-biome-ci-lint-')))

    if (contents !== null) {
        project.write('package.json', contents)
    }

    return project
}

function packageJson(script: string): string {
    return JSON.stringify({
        scripts: { 'ci-lint': script },
        devDependencies: { '@biomejs/biome': '^2.6.11' },
    })
}

it.each([
    ['no package.json', null],
    ['no Biome', '{"scripts": {"ci-lint": "eslint ."}}'],
])('stays silent in a project without Biome: %s', (_, contents) => {
    const comments = new CommentCollector()

    expect(new BiomeFixesInCiLintCheck(withPackage(contents), comments).check()).toBe('pass')
    expect(comments.all()).toEqual([])
})

it('finds Biome in dependencies too', () => {
    const project = withPackage('{"dependencies": {"@biomejs/biome": "^2.6.11"}}')

    expect(new BiomeFixesInCiLintCheck(project, new CommentCollector()).check()).toBe('fail')
})

it.each([
    ['standard', CONDITIONAL, 'pass'],
    [
        'quoted true and extra whitespace',
        'if [ "$CI" = "true" ] ; then  biome ci ;  else biome check --write ; fi',
        'pass',
    ],
    ['mentions biome.json elsewhere', `test -f biome.json && ${CONDITIONAL}`, 'pass'],
    ['inverted condition', 'if [ -z "$CI" ]; then biome ci; else biome check --write; fi', 'fail'],
    ['swapped branches', 'if [ "$CI" = true ]; then biome check --write; else biome ci; fi', 'fail'],
    ['never fixes', 'if [ "$CI" = true ]; then biome ci; else biome check; fi', 'fail'],
    ['second Biome run', `${CONDITIONAL} && biome check --write`, 'fail'],
])('judges the script: %s', (_, script, expected) => {
    const project = withPackage(packageJson(script))

    expect(new BiomeFixesInCiLintCheck(project, new CommentCollector()).check()).toBe(expected)
})

it.each([
    ['biome ci', 'only reports'],
    ['biome check', 'only reports'],
    ['biome check --write', 'fix files in CI too'],
    ['npm run lint -- --write', 'does not run Biome directly'],
    ['npx biome ci', 'not run Biome in the standard form'],
])('explains what is wrong with "%s"', (script, problem) => {
    const comments = new CommentCollector()

    expect(new BiomeFixesInCiLintCheck(withPackage(packageJson(script)), comments).check()).toBe('fail')
    expect(comments.all()).toHaveLength(1)
    expect(comments.all()[0]).toContain('ci-lint script in package.json')
    expect(comments.all()[0]).toContain(problem)
    expect(comments.all()[0]).toContain(CONDITIONAL)
})

it('only writes when fixing, and only once', () => {
    const project = withPackage(packageJson('biome ci'))
    const check = new BiomeFixesInCiLintCheck(project, new CommentCollector())

    expect(check.check()).toBe('fail')
    expect(project.read('package.json')).toBe(packageJson('biome ci'))

    expect(check.fix()).toBe('pass')
    expect(project.read('package.json')).toBe(packageJson(CONDITIONAL))

    expect(check.fix()).toBe('pass')
    expect(project.read('package.json')).toBe(packageJson(CONDITIONAL))
})

it.each([
    'biome ci || true',
    'biome ci $(git ls-files)',
    'biome ci js && biome ci policy',
    'biome check --staged',
    'npx biome ci',
])('leaves "%s" alone, which it cannot rewrite safely', (script) => {
    const project = withPackage(packageJson(script))

    expect(new BiomeFixesInCiLintCheck(project, new CommentCollector()).fix()).toBe('fail')
    expect(project.read('package.json')).toBe(packageJson(script))
})

it('does not touch an invalid package.json', () => {
    const project = withPackage('{"scripts": ')
    const comments = new CommentCollector()

    expect(new BiomeFixesInCiLintCheck(project, comments).fix()).toBe('fail')
    expect(comments.all()).toEqual(['package.json is not valid JSON'])
    expect(project.read('package.json')).toBe('{"scripts": ')
})
