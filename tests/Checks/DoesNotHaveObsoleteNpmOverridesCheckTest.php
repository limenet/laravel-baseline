<?php

use Limenet\LaravelBaseline\Checks\Checks\DoesNotHaveObsoleteNpmOverridesCheck;
use Limenet\LaravelBaseline\Enums\CheckResult;

/**
 * @param  array<string,mixed>  $overrides
 * @return array<string,string>
 */
function obsoleteOverrideFiles(array $overrides): array
{
    return [
        'package.json' => (string) json_encode(['private' => true, 'overrides' => $overrides]),
        'package-lock.json' => (string) json_encode(['packages' => [
            '' => new stdClass,
            'node_modules/vite' => ['version' => '7.0.0', 'dependencies' => ['rollup' => '^4.43.0']],
            'node_modules/rollup' => ['version' => '4.63.6'],
        ]]),
    ];
}

it('doesNotHaveObsoleteNpmOverrides passes silently without a package.json', function (): void {
    $this->withTempBasePath(['composer.json' => '{}']);

    [$check, $collector] = makeCheckWithCollector(DoesNotHaveObsoleteNpmOverridesCheck::class);

    expect($check->check())->toBe(CheckResult::PASS)
        ->and($collector->all())->toBe([]);
});

it('doesNotHaveObsoleteNpmOverrides passes when no lock file proves anything', function (?string $lock): void {
    $files = obsoleteOverrideFiles(['rollup' => '^4.50.0']);
    unset($files['package-lock.json']);
    $this->withTempBasePath($lock === null ? $files : [...$files, 'package-lock.json' => $lock]);

    expect(makeCheck(DoesNotHaveObsoleteNpmOverridesCheck::class)->check())->toBe(CheckResult::PASS);
})->with([
    'missing' => [null],
    'not valid JSON' => ['<<<<<<< HEAD'],
]);

it('doesNotHaveObsoleteNpmOverrides names the entry and why it is obsolete', function (array $overrides, string $expected): void {
    $this->withTempBasePath(obsoleteOverrideFiles($overrides));

    [$check, $collector] = makeCheckWithCollector(DoesNotHaveObsoleteNpmOverridesCheck::class);

    expect($check->check())->toBe(CheckResult::FAIL)
        ->and($collector->all())->toBe([$expected]);
})->with([
    'dependents caught up' => [['rollup' => '^4.50.0'], 'Obsolete override in package.json: Remove "rollup: ^4.50.0" from the "overrides" section, npm picks an allowed version without it: vite ^4.43.0 (run `npm install` afterward to sync package-lock.json)'],
    'no dependents' => [['vite' => ['gone' => '1.0.0']], 'Obsolete override in package.json: Remove "vite > gone: 1.0.0" from the "overrides" section, nothing in package-lock.json depends on it (run `npm install` afterward to sync package-lock.json)'],
]);

it('doesNotHaveObsoleteNpmOverrides fix drops an emptied overrides section', function (): void {
    $this->withTempBasePath(obsoleteOverrideFiles(['vite' => ['rollup' => '^4.50.0']]));

    expect(makeCheck(DoesNotHaveObsoleteNpmOverridesCheck::class)->fix())->toBe(CheckResult::PASS)
        ->and(json_decode((string) file_get_contents(base_path('package.json')), true))->toBe(['private' => true]);
});
