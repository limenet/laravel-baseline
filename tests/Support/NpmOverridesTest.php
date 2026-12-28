<?php

use Limenet\LaravelBaseline\Support\NpmOverride;
use Limenet\LaravelBaseline\Support\NpmOverrides;

/*
 * Mirrored by js/tests/npm-overrides.test.ts: a case added here belongs there too.
 */
it('sorts an override by whether npm would do the same without it', function (array $overrides, ?array $packages, array $obsolete, array $unresolved): void {
    $sorted = new NpmOverrides(
        [...($packages[''] ?? []), 'overrides' => $overrides],
        $packages === null ? ['lockfileVersion' => 1] : ['packages' => $packages],
    );
    $describe = fn (NpmOverride $override): string => $override->describe();

    expect(array_map($describe, $sorted->obsolete()))->toBe($obsolete)
        ->and(array_map($describe, $sorted->unresolved()))->toBe($unresolved);
})->with([
    'floor every dependent has caught up with' => [
        ['undici' => '^7.29.1'],
        [
            '' => ['devDependencies' => ['cheerio' => '^1.0.0', 'release-it' => '^21.0.0']],
            'node_modules/cheerio' => ['version' => '1.2.0', 'dependencies' => ['undici' => '^7.19.0']],
            'node_modules/release-it' => ['version' => '21.1.2', 'dependencies' => ['undici' => '7.30.2']],
            'node_modules/undici' => ['version' => '7.30.5'],
        ],
        ['undici: ^7.29.1'],
        [],
    ],
    'nested overrides, one caught up and one for an indirect dependency still forced' => [
        ['release-it' => ['undici' => '^7.29.1', 'basic-ftp' => '^6.2.1']],
        [
            '' => [],
            'node_modules/release-it' => ['version' => '20.0.0', 'dependencies' => ['undici' => '7.29.1', 'proxy-agent' => '^6.0.0']],
            'node_modules/release-it/node_modules/undici' => ['version' => '7.30.1'],
            'node_modules/undici' => ['version' => '8.12.2'],
            'node_modules/jsdom' => ['version' => '29.0.0', 'dependencies' => ['undici' => '^8.12.1']],
            'node_modules/proxy-agent' => ['version' => '6.5.0', 'dependencies' => ['get-uri' => '^6.0.0']],
            'node_modules/get-uri' => ['version' => '6.0.4', 'dependencies' => ['basic-ftp' => '^5.3.1']],
            'node_modules/basic-ftp' => ['version' => '6.2.3'],
        ],
        ['release-it > undici: ^7.29.1'],
        ['release-it > basic-ftp: ^6.2.1'],
    ],
    'the same floor at the top level reaches a dependent outside it' => [
        ['undici' => '^7.29.1'],
        [
            '' => [],
            'node_modules/release-it' => ['version' => '20.0.0', 'dependencies' => ['undici' => '7.29.1', 'proxy-agent' => '^6.0.0']],
            'node_modules/release-it/node_modules/undici' => ['version' => '7.30.1'],
            'node_modules/undici' => ['version' => '8.12.2'],
            'node_modules/jsdom' => ['version' => '29.0.0', 'dependencies' => ['undici' => '^8.12.1']],
            'node_modules/proxy-agent' => ['version' => '6.5.0', 'dependencies' => ['get-uri' => '^6.0.0']],
            'node_modules/get-uri' => ['version' => '6.0.4', 'dependencies' => ['basic-ftp' => '^5.3.1']],
            'node_modules/basic-ftp' => ['version' => '6.2.3'],
        ],
        [],
        ['undici: ^7.29.1'],
    ],
    'forced major' => [
        ['dep' => '^11.1.1'],
        [
            '' => [],
            'node_modules/parent' => ['version' => '1.0.0', 'dependencies' => ['dep' => '^7.0.3']],
            'node_modules/dep' => ['version' => '11.1.1'],
        ],
        [],
        ['dep: ^11.1.1'],
    ],
    'pin holding back newer releases' => [
        ['dep' => '4.63.6'],
        [
            '' => [],
            'node_modules/parent' => ['version' => '1.0.0', 'dependencies' => ['dep' => '^4.43.0']],
            'node_modules/dep' => ['version' => '4.63.6'],
        ],
        [],
        ['dep: 4.63.6'],
    ],
    'pin the dependent now shares' => [
        ['dep' => '4.63.6'],
        [
            '' => [],
            'node_modules/parent' => ['version' => '1.0.0', 'dependencies' => ['dep' => '4.63.6']],
            'node_modules/dep' => ['version' => '4.63.6'],
        ],
        ['dep: 4.63.6'],
        [],
    ],
    'cap below what the dependent allows' => [
        ['dep' => '^7.0.0'],
        [
            '' => [],
            'node_modules/parent' => ['version' => '1.0.0', 'dependencies' => ['dep' => '>=6']],
            'node_modules/dep' => ['version' => '7.2.0'],
        ],
        [],
        ['dep: ^7.0.0'],
    ],
    'cap the dependent now shares' => [
        ['dep' => '^7.0.0'],
        [
            '' => [],
            'node_modules/parent' => ['version' => '1.0.0', 'dependencies' => ['dep' => '>=6.0.0 <8.0.0']],
            'node_modules/dep' => ['version' => '7.2.0'],
        ],
        ['dep: ^7.0.0'],
        [],
    ],
    'one of two alternatives is outside the override' => [
        ['dep' => '^7.1.0'],
        [
            '' => [],
            'node_modules/parent' => ['version' => '1.0.0', 'dependencies' => ['dep' => '^7.0.0 || ^8.0.0']],
            'node_modules/dep' => ['version' => '7.2.0'],
        ],
        [],
        ['dep: ^7.1.0'],
    ],
    'tilde on a partial version stops at the next minor' => [
        ['dep' => '~1.2.0'],
        [
            '' => [],
            'node_modules/parent' => ['version' => '1.0.0', 'dependencies' => ['dep' => '~1.2']],
            'node_modules/dep' => ['version' => '1.2.5'],
        ],
        ['dep: ~1.2.0'],
        [],
    ],
    'scoped nested override lifting a peer range' => [
        ['@fortawesome/vue-fontawesome' => ['@fortawesome/fontawesome-svg-core' => '^7.3.1']],
        [
            '' => ['devDependencies' => ['@fortawesome/fontawesome-svg-core' => '^7.3.1', '@fortawesome/vue-fontawesome' => '^2.0.10']],
            'node_modules/@fortawesome/vue-fontawesome' => ['version' => '2.0.10', 'peerDependencies' => ['@fortawesome/fontawesome-svg-core' => '~1 || ~6']],
            'node_modules/@fortawesome/fontawesome-svg-core' => ['version' => '7.3.1'],
        ],
        [],
        ['@fortawesome/vue-fontawesome > @fortawesome/fontawesome-svg-core: ^7.3.1'],
    ],
    'nothing depends on the package' => [
        ['gone' => '^2.0.0'],
        [
            '' => [],
            'node_modules/parent' => ['version' => '1.0.0', 'dependencies' => ['dep' => '^1.0.0']],
            'node_modules/dep' => ['version' => '1.0.0'],
        ],
        ['gone: ^2.0.0'],
        [],
    ],
    'the parent of a nested override is gone' => [
        ['gone' => ['dep' => '^2.0.0']],
        [
            '' => [],
            'node_modules/parent' => ['version' => '1.0.0', 'dependencies' => ['dep' => '^1.0.0']],
            'node_modules/dep' => ['version' => '1.0.0'],
        ],
        ['gone > dep: ^2.0.0'],
        [],
    ],
    'optional peer that is not installed' => [
        ['dep' => '^2.0.0'],
        [
            '' => [],
            'node_modules/parent' => ['version' => '1.0.0', 'peerDependencies' => ['dep' => '^1.0.0'], 'peerDependenciesMeta' => ['dep' => ['optional' => true]]],
        ],
        ['dep: ^2.0.0'],
        [],
    ],
    'dependency that is not installed' => [
        ['dep' => '^2.0.0'],
        [
            '' => [],
            'node_modules/parent' => ['version' => '1.0.0', 'optionalDependencies' => ['dep' => '^1.0.0']],
        ],
        [],
        ['dep: ^2.0.0'],
    ],
    'dot key next to a nested override' => [
        ['parent' => ['.' => '^1.0.0', 'dep' => '^2.0.0']],
        [
            '' => ['dependencies' => ['parent' => '^1.0.0']],
            'node_modules/parent' => ['version' => '1.0.0', 'dependencies' => ['dep' => '^1.0.0']],
            'node_modules/dep' => ['version' => '2.0.0'],
        ],
        ['parent: ^1.0.0'],
        ['parent > dep: ^2.0.0'],
    ],
    'reference to the project\'s own range, still forcing' => [
        ['dep' => '$dep'],
        [
            '' => ['dependencies' => ['dep' => '^2.0.0']],
            'node_modules/parent' => ['version' => '1.0.0', 'dependencies' => ['dep' => '^1.0.0']],
            'node_modules/dep' => ['version' => '2.0.0'],
        ],
        [],
        ['dep: $dep'],
    ],
    'reference to the project\'s own range, caught up' => [
        ['dep' => '$dep'],
        [
            '' => ['dependencies' => ['dep' => '^2.0.0']],
            'node_modules/parent' => ['version' => '1.0.0', 'dependencies' => ['dep' => '^2.0.0']],
            'node_modules/dep' => ['version' => '2.0.0'],
        ],
        ['dep: $dep'],
        [],
    ],
    'reference to a package the project does not declare' => [
        ['dep' => '$other'],
        [
            '' => [],
            'node_modules/parent' => ['version' => '1.0.0', 'dependencies' => ['dep' => '^1.0.0']],
            'node_modules/dep' => ['version' => '1.0.0'],
        ],
        [],
        ['dep: $other'],
    ],
    'dependent in a workspace' => [
        ['dep' => '^2.0.0'],
        [
            '' => ['workspaces' => ['packages/*']],
            'node_modules/app' => ['resolved' => 'packages/app', 'link' => true],
            'packages/app' => ['version' => '1.0.0', 'devDependencies' => ['dep' => '^1.0.0']],
            'node_modules/dep' => ['version' => '2.0.0'],
        ],
        [],
        ['dep: ^2.0.0'],
    ],
    'nested below a workspace' => [
        ['app' => ['dep' => '^2.0.0']],
        [
            '' => ['workspaces' => ['packages/*']],
            'node_modules/app' => ['resolved' => 'packages/app', 'link' => true],
            'packages/app' => ['version' => '1.0.0', 'dependencies' => ['dep' => '^1.0.0']],
            'node_modules/dep' => ['version' => '2.0.0'],
        ],
        [],
        ['app > dep: ^2.0.0'],
    ],
    'version selector' => [
        ['dep@^1' => '^1.0.0'],
        [
            '' => [],
            'node_modules/parent' => ['version' => '1.0.0', 'dependencies' => ['dep' => '^1.0.0']],
            'node_modules/dep' => ['version' => '1.0.0'],
        ],
        [],
        ['dep@^1: ^1.0.0'],
    ],
    'several overrides for one package' => [
        ['dep' => '^1.0.0', 'parent' => ['dep' => '^1.0.0']],
        [
            '' => [],
            'node_modules/parent' => ['version' => '1.0.0', 'dependencies' => ['dep' => '^1.0.0']],
            'node_modules/dep' => ['version' => '1.0.0'],
        ],
        [],
        ['dep: ^1.0.0', 'parent > dep: ^1.0.0'],
    ],
    'alias as the value' => [
        ['dep' => 'npm:fork@^1.0.0'],
        [
            '' => [],
            'node_modules/parent' => ['version' => '1.0.0', 'dependencies' => ['dep' => '^1.0.0']],
            'node_modules/dep' => ['version' => '1.0.0'],
        ],
        [],
        ['dep: npm:fork@^1.0.0'],
    ],
    'dependent asking for a git reference' => [
        ['dep' => '^1.0.0'],
        [
            '' => [],
            'node_modules/parent' => ['version' => '1.0.0', 'dependencies' => ['dep' => 'github:acme/dep']],
            'node_modules/dep' => ['version' => '1.0.0'],
        ],
        [],
        ['dep: ^1.0.0'],
    ],
    'lock file without packages' => [
        ['dep' => '^1.0.0'],
        null,
        [],
        ['dep: ^1.0.0'],
    ],
]);

it('judges nothing without a lock file', function (): void {
    expect((new NpmOverrides(['overrides' => ['dep' => '^1.0.0']], null))->obsolete())->toBe([]);
});

it('has nothing to sort without overrides', function (array $packageJson): void {
    $overrides = new NpmOverrides($packageJson, ['packages' => ['' => []]]);

    expect($overrides->obsolete())->toBe([])
        ->and($overrides->unresolved())->toBe([]);
})->with([
    'no section' => [[]],
    'empty section' => [['overrides' => []]],
    'not an object' => [['overrides' => 'nonsense']],
]);

it('removes the obsolete overrides and the objects they leave empty', function (): void {
    $overrides = new NpmOverrides(
        ['name' => 'app', 'overrides' => ['gone' => ['a' => '1.0.0', 'deeper' => ['b' => '1.0.0']], 'dep' => '^2.0.0'], 'private' => true],
        ['packages' => ['' => [], 'node_modules/parent' => ['version' => '1.0.0', 'dependencies' => ['dep' => '^1.0.0']]]],
    );

    expect($overrides->withoutObsolete())->toBe(['name' => 'app', 'overrides' => ['dep' => '^2.0.0'], 'private' => true]);
});
