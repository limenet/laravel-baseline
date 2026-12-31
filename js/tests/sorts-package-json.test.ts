import { mkdtempSync } from 'node:fs'
import { tmpdir } from 'node:os'
import { join } from 'node:path'
import { expect, it } from 'vitest'
import { CommentCollector } from '../src/checks/check.js'
import { SortsPackageJsonCheck } from '../src/checks/sorts-package-json-check.js'
import { Project } from '../src/project.js'

function run(contents: string) {
    const project = Project.at(mkdtempSync(join(tmpdir(), 'baseline-sorts-')))
    const comments = new CommentCollector()

    project.write('package.json', contents)

    return { project, comments, check: new SortsPackageJsonCheck(project, comments) }
}

it('names the expected order without writing on a dry run', () => {
    const contents = '{"custom": 1, "scripts": {}, "name": "a"}'
    const { project, comments, check } = run(contents)

    expect(check.check()).toBe('fail')
    expect(comments.all()).toStrictEqual([
        'Unsorted keys in package.json: Order the top-level keys as name, scripts, custom',
    ])
    expect(project.read('package.json')).toBe(contents)
})

it.each([
    ['invalid JSON', '{"scripts": {}, "name": "a",}', 'Invalid package.json'],
    [
        'duplicate key',
        '{"scripts": {}, "name": "a", "scripts": {"b": "c"}}',
        'Duplicate keys in package.json: Merge the repeated "scripts"',
    ],
])('leaves a file it cannot sort safely alone: %s', (_name, contents, comment) => {
    const { project, comments, check } = run(contents)

    expect(check.fix()).toBe('fail')
    expect(comments.all()).toHaveLength(1)
    expect(comments.all()[0]).toContain(comment)
    expect(project.read('package.json')).toBe(contents)
})
