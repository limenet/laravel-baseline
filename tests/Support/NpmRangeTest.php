<?php

use Composer\Semver\Constraint\Constraint;
use Composer\Semver\VersionParser;
use Limenet\LaravelBaseline\Support\NpmRange;

it('reads a range the way npm does', function (string $range, array $included, array $excluded): void {
    $constraint = NpmRange::parse($range);
    $matches = fn (string $version): bool => $constraint?->matches(new Constraint('==', (new VersionParser)->normalize($version))) ?? false;

    expect(array_values(array_filter([...$included, ...$excluded], $matches)))->toBe($included);
})->with([
    'exact' => ['1.2.3', ['1.2.3'], ['1.2.2', '1.2.4']],
    'exact with prefix' => ['=v1.2.3', ['1.2.3'], ['1.2.4']],
    'build metadata' => ['1.2.3+build.5', ['1.2.3'], ['1.2.4']],
    'bare minor' => ['1.2', ['1.2.0', '1.2.9'], ['1.1.9', '1.3.0']],
    'bare major' => ['1', ['1.0.0', '1.9.9'], ['0.9.9', '2.0.0']],
    'wildcard patch' => ['1.2.x', ['1.2.0', '1.2.9'], ['1.3.0']],
    'wildcard' => ['*', ['0.0.1', '99.0.0'], []],
    'empty' => ['', ['0.0.1', '99.0.0'], []],
    'tilde' => ['~1.2.3', ['1.2.3', '1.2.9'], ['1.2.2', '1.3.0']],
    'tilde minor' => ['~1.2', ['1.2.0', '1.2.9'], ['1.3.0']],
    'tilde major' => ['~1', ['1.0.0', '1.9.0'], ['2.0.0']],
    'caret' => ['^1.2.3', ['1.2.3', '1.9.0'], ['1.2.2', '2.0.0']],
    'caret on a wildcard' => ['^1.x', ['1.0.0', '1.9.0'], ['2.0.0']],
    'caret below 1.0' => ['^0.2.3', ['0.2.3', '0.2.9'], ['0.3.0']],
    'caret below 0.1' => ['^0.0.3', ['0.0.3'], ['0.0.4']],
    'caret on 0.0' => ['^0.0', ['0.0.0', '0.0.9'], ['0.1.0']],
    'caret on 0' => ['^0', ['0.0.0', '0.9.0'], ['1.0.0']],
    'caret on a prerelease' => ['^1.2.3-beta.1', ['1.2.3-beta.2', '1.2.3'], ['1.2.2', '2.0.0']],
    'above a minor' => ['>1.2', ['1.3.0'], ['1.2.0', '1.2.9']],
    'above a major' => ['>1', ['2.0.0'], ['1.9.0']],
    'up to a minor' => ['<=1.2', ['1.2.9', '0.1.0'], ['1.3.0']],
    'below a minor' => ['<1.2', ['1.1.9'], ['1.2.0']],
    'comparators with spaces' => ['>= 1.2.3 < 2', ['1.2.3', '1.9.0'], ['1.2.2', '2.0.0']],
    'hyphen' => ['1.2 - 1.4', ['1.2.0', '1.4.9'], ['1.1.9', '1.5.0']],
    'alternatives' => ['~1 || ~6', ['1.5.0', '6.5.0'], ['2.0.0', '7.0.0']],
    'alternatives without spaces' => ['^1.20.0||^2.0.0', ['1.20.0', '2.5.0'], ['1.19.0', '3.0.0']],
]);

it('does not read what is not a range', function (string $range): void {
    expect(NpmRange::parse($range))->toBeNull();
})->with(['latest', 'npm:fork@^1.0.0', 'github:acme/dep', 'file:../dep', '^1.0.0 || latest', '<*', '$dep']);
