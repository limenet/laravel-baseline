import { execFileSync } from 'node:child_process'
import { mkdtempSync } from 'node:fs'
import { tmpdir } from 'node:os'
import { join, resolve } from 'node:path'
import { expect, it } from 'vitest'
import { policy } from '../src/policy.js'
import { JsonKeyOrder } from '../src/support/json-key-order.js'

const ORDER = ['name', 'version', 'scripts']

// Mirrored by tests/Support/JsonKeyOrderTest.php: a case added here belongs there too.
it.each([
    [
        'four spaces',
        '{\n    "version": "1",\n    "name": "a"\n}\n',
        '{\n    "name": "a",\n    "version": "1"\n}\n',
    ],
    ['two spaces', '{\n  "version": "1",\n  "name": "a"\n}\n', '{\n  "name": "a",\n  "version": "1"\n}\n'],
    [
        'tabs and CRLF',
        '{\r\n\t"version": "1",\r\n\t"name": "a"\r\n}\r\n',
        '{\r\n\t"name": "a",\r\n\t"version": "1"\r\n}\r\n',
    ],
    ['single line', '{"version":"1","name":"a"}', '{"name":"a","version":"1"}'],
    [
        'nested order and short arrays',
        '{\n  "scripts": { "z": ["b", "a"], "a": {} },\n  "name": "a"\n}\n',
        '{\n  "name": "a",\n  "scripts": { "z": ["b", "a"], "a": {} }\n}\n',
    ],
    [
        'structure characters in strings',
        '{"version":"},{\\"name\\":1","name":"ü/\\\\"}',
        '{"name":"ü/\\\\","version":"},{\\"name\\":1"}',
    ],
    [
        'unlisted keys',
        '{"_b":1,"b":1,"a10":1,"_a":1,"B":1,"a2":1,"7":1,"name":1}',
        '{"name":1,"7":1,"B":1,"a10":1,"a2":1,"b":1,"_a":1,"_b":1}',
    ],
    ['empty object', '{}\n', '{}\n'],
])('moves top-level entries as text: %s', (_name, source, expected) => {
    const sorted = JsonKeyOrder.parse(source)?.sorted(ORDER)

    expect(sorted?.source).toBe(expected)
    // The recorded offsets describe the new document, so sorting again is a no-op.
    expect(sorted?.sorted(ORDER).source).toBe(expected)
    expect(JsonKeyOrder.parse(expected)?.keys()).toStrictEqual(sorted?.keys())
})

it.each(['', '[]', '"name"', 'null', '{"name": "a",}', '{\n  // comment\n  "name": "a"\n}', '{"name": '])(
    'reads only JSON objects: %j',
    (source) => {
        expect(JsonKeyOrder.parse(source)).toBeUndefined()
    },
)

it('lists repeated keys once each', () => {
    const repeated = JsonKeyOrder.parse('{"a":1,"b":1,"a":2,"a":3,"c":{"d":1,"d":2}}')

    expect(repeated?.duplicates()).toStrictEqual(['a'])
    expect(JsonKeyOrder.parse('{"a":1,"b":1}')?.duplicates()).toStrictEqual([])
})

it("agrees with Biome's useSortedPackageJson", () => {
    const order = policy().strings('manifestKeyOrder.packageJson')
    const shuffled = ['_b', 'zeta', 'Beta', 'alpha10', '_a', 'alpha2', 'allowScripts', ...order].reverse()
    const source = JSON.stringify(Object.fromEntries(shuffled.map((key) => [key, {}])))

    // From a temporary directory: this repository's biome.json leaves package.json out.
    const biome = execFileSync(
        process.execPath,
        [
            resolve('node_modules/@biomejs/biome/bin/biome'),
            'check',
            '--write',
            '--only=assist/source/useSortedPackageJson',
            '--stdin-file-path=package.json',
        ],
        { cwd: mkdtempSync(join(tmpdir(), 'baseline-key-order-')), input: source, encoding: 'utf8' },
    )

    expect(JsonKeyOrder.parse(source)?.sorted(order).keys()).toStrictEqual(Object.keys(JSON.parse(biome)))
})
