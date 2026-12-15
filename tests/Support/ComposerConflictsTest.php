<?php

use Limenet\LaravelBaseline\Support\ComposerConflicts;

it('sorts a conflict by whether the installed version is past it', function (string $excluded, ?string $installed, string $expected): void {
    $conflicts = new ComposerConflicts(
        ['acme/widget' => $excluded],
        $installed === null ? [] : ['acme/widget' => $installed],
    );

    $actual = match (true) {
        $conflicts->obsolete() !== [] => 'obsolete',
        $conflicts->unresolved() !== [] => 'unresolved',
        default => 'ignored',
    };

    expect($actual)->toBe($expected);
})->with([
    'skipped release, newer installed' => ['7.26.1', 'v7.29.0', 'obsolete'],
    'skipped release, older installed' => ['7.26.1', 'v7.26.0', 'unresolved'],
    'skipped release, itself still locked' => ['7.26.1', 'v7.26.1', 'unresolved'],
    'skipped range, newer installed' => ['>=7.26 <7.27', '7.27.0', 'obsolete'],
    'skipped major, newer installed' => ['^1.0', '2.0.0', 'obsolete'],
    'several releases, all passed' => ['7.26.1 || 7.28.0', '7.29.0', 'obsolete'],
    'several releases, one still ahead' => ['7.26.1 || 7.28.0', '7.27.0', 'unresolved'],
    'open-ended cap' => ['>=8.0', '7.29.0', 'unresolved'],
    'not installed' => ['7.26.1', null, 'unresolved'],
    'installed from a branch' => ['7.26.1', 'dev-main', 'unresolved'],
    'installed from a version branch' => ['7.26.1', '8.x-dev', 'unresolved'],
    'excluded branch' => ['dev-main', '7.29.0', 'unresolved'],
    'floor' => ['<6.4.12', '7.0.0', 'ignored'],
    'floor, not installed' => ['<6.4.12', null, 'ignored'],
    'ban' => ['*', null, 'ignored'],
    'floor plus passed release' => ['<7.0 || 7.3.1', '7.4.0', 'ignored'],
    'floor plus release still ahead' => ['<7.0 || 7.3.1', '7.2.0', 'unresolved'],
    'unparsable' => ['self.version', '7.0.0', 'ignored'],
]);

it('looks packages up case-insensitively, as Composer does', function (): void {
    $conflicts = new ComposerConflicts(['Acme/Widget' => '1.0.0'], ['acme/widget' => '1.0.1']);

    expect($conflicts->obsolete())->toBe(['Acme/Widget' => '1.0.0'])
        ->and($conflicts->lockedVersion('Acme/Widget'))->toBe('1.0.1');
});
