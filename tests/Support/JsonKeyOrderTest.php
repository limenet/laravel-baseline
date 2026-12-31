<?php

use Limenet\LaravelBaseline\Support\JsonKeyOrder;

// Mirrored by js/tests/json-key-order.test.ts: a case added here belongs there too.
it('moves top-level entries as text', function (string $source, string $expected): void {
    $sorted = JsonKeyOrder::parse($source)?->sorted(['name', 'version', 'scripts']);

    expect($sorted?->source())->toBe($expected)
        // The recorded offsets describe the new document, so sorting again is a no-op.
        ->and($sorted?->sorted(['name', 'version', 'scripts'])->source())->toBe($expected)
        ->and(JsonKeyOrder::parse($expected)?->keys())->toBe($sorted?->keys());
})->with([
    'four spaces' => ["{\n    \"version\": \"1\",\n    \"name\": \"a\"\n}\n", "{\n    \"name\": \"a\",\n    \"version\": \"1\"\n}\n"],
    'two spaces' => ["{\n  \"version\": \"1\",\n  \"name\": \"a\"\n}\n", "{\n  \"name\": \"a\",\n  \"version\": \"1\"\n}\n"],
    'tabs and CRLF' => ["{\r\n\t\"version\": \"1\",\r\n\t\"name\": \"a\"\r\n}\r\n", "{\r\n\t\"name\": \"a\",\r\n\t\"version\": \"1\"\r\n}\r\n"],
    'single line' => ['{"version":"1","name":"a"}', '{"name":"a","version":"1"}'],
    'nested order and short arrays' => [
        "{\n  \"scripts\": { \"z\": [\"b\", \"a\"], \"a\": {} },\n  \"name\": \"a\"\n}\n",
        "{\n  \"name\": \"a\",\n  \"scripts\": { \"z\": [\"b\", \"a\"], \"a\": {} }\n}\n",
    ],
    'structure characters in strings' => ['{"version":"},{\"name\":1","name":"ü/\\\\"}', '{"name":"ü/\\\\","version":"},{\"name\":1"}'],
    'unlisted keys' => ['{"_b":1,"b":1,"a10":1,"_a":1,"B":1,"a2":1,"7":1,"name":1}', '{"name":1,"7":1,"B":1,"a10":1,"a2":1,"b":1,"_a":1,"_b":1}'],
    'empty object' => ["{}\n", "{}\n"],
]);

it('reads only JSON objects', function (string $source): void {
    expect(JsonKeyOrder::parse($source))->toBeNull();
})->with(['', '[]', '"name"', 'null', '{"name": "a",}', "{\n  // comment\n  \"name\": \"a\"\n}", '{"name": ']);

it('lists repeated keys once each', function (): void {
    expect(JsonKeyOrder::parse('{"a":1,"b":1,"a":2,"a":3,"c":{"d":1,"d":2}}')?->duplicates())->toBe(['a'])
        ->and(JsonKeyOrder::parse('{"a":1,"b":1}')?->duplicates())->toBe([]);
});
