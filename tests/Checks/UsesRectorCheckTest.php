<?php

use Limenet\LaravelBaseline\Checks\Checks\UsesRectorCheck;
use Limenet\LaravelBaseline\Enums\CheckResult;
use Limenet\LaravelBaseline\Project\FilesystemProject;
use Limenet\LaravelBaseline\Project\Profile;

it('usesRector fails unless both rector packages installed and ci-lint script configured', function (): void {
    // FAIL when packages not installed
    bindFakeComposer(['rector/rector' => true, 'driftingly/rector-laravel' => false]);
    $this->withTempBasePath(['composer.json' => json_encode(['name' => 'tmp'])]);

    $check = makeCheck(UsesRectorCheck::class);
    expect($check->check())->toBe(CheckResult::FAIL);

    // FAIL when packages installed but ci-lint script missing
    bindFakeComposer(['rector/rector' => true, 'driftingly/rector-laravel' => true]);
    $this->withTempBasePath(['composer.json' => json_encode(['scripts' => []])]);

    $check = makeCheck(UsesRectorCheck::class);
    expect($check->check())->toBe(CheckResult::FAIL);

    // PASS when packages installed and ci-lint script configured
    bindFakeComposer(['rector/rector' => true, 'driftingly/rector-laravel' => true]);
    $composer = ['scripts' => ['ci-lint' => ['rector']]];
    $this->withTempBasePath(['composer.json' => json_encode($composer)]);

    $check = makeCheck(UsesRectorCheck::class);
    expect($check->check())->toBe(CheckResult::PASS);
});

it('usesRector fails when the driftingly/rector-laravel constraint is below 2.7.0', function (): void {
    bindFakeComposer(['rector/rector' => true, 'driftingly/rector-laravel' => true]);
    $composer = [
        'require-dev' => ['driftingly/rector-laravel' => '^2.6.1'],
        'scripts' => ['ci-lint' => ['rector']],
    ];
    $this->withTempBasePath(['composer.json' => json_encode($composer)]);

    $check = makeCheck(UsesRectorCheck::class);
    expect($check->check())->toBe(CheckResult::FAIL);
    expect(implode("\n", $check->getComments()))->toContain('driftingly/rector-laravel constraint is too low');
});

it('usesRector accepts a driftingly/rector-laravel constraint at the floor', function (): void {
    bindFakeComposer(['rector/rector' => true, 'driftingly/rector-laravel' => true]);
    $composer = [
        'require-dev' => ['driftingly/rector-laravel' => '^2.7'],
        'scripts' => ['ci-lint' => ['rector']],
    ];
    $this->withTempBasePath(['composer.json' => json_encode($composer)]);

    expect(makeCheck(UsesRectorCheck::class)->check())->toBe(CheckResult::PASS);
});

it('usesRector fails when the rector/rector constraint is below 2.9.0', function (Profile $profile): void {
    $project = makeProject($profile, ['composer.json' => json_encode([
        'require-dev' => ['rector/rector' => '^2.6'],
        'scripts' => ['ci-lint' => ['./vendor/bin/rector']],
    ])]);

    $check = makeCheck(UsesRectorCheck::class, $project);
    expect($check->check())->toBe(CheckResult::FAIL);
    expect(implode("\n", $check->getComments()))->toContain('rector/rector constraint is too low')->toContain('^2.9.0');
})->with([Profile::Php, Profile::WordPress]);

it('usesRector fails a Laravel project when the rector/rector constraint is below 2.9.0', function (): void {
    bindFakeComposer(['rector/rector' => true, 'driftingly/rector-laravel' => true]);
    $composer = [
        'require-dev' => ['rector/rector' => '^2.5.8', 'driftingly/rector-laravel' => '^2.7'],
        'scripts' => ['ci-lint' => ['rector']],
    ];
    $this->withTempBasePath(['composer.json' => json_encode($composer)]);

    $check = makeCheck(UsesRectorCheck::class);
    expect($check->check())->toBe(CheckResult::FAIL);
    expect(implode("\n", $check->getComments()))->toContain('rector/rector constraint is too low');
});

it('usesRector does not require rector-laravel outside Laravel', function (Profile $profile): void {
    $project = makeProject($profile, ['composer.json' => json_encode([
        'require-dev' => ['rector/rector' => '^2.9'],
        'scripts' => ['ci-lint' => ['./vendor/bin/rector']],
    ])]);

    expect(makeCheck(UsesRectorCheck::class, $project)->check())->toBe(CheckResult::PASS);
})->with([Profile::Php, Profile::WordPress]);

it('usesRector adds rector to ci-lint outside Laravel', function (): void {
    $project = makeProject(Profile::Php, ['composer.json' => json_encode([
        'require-dev' => ['rector/rector' => '^2.9'],
        'scripts' => ['ci-lint' => ['phpstan']],
    ])]);

    expect(makeCheck(UsesRectorCheck::class, $project)->fix())->toBe(CheckResult::PASS)
        ->and(json_decode((string) file_get_contents($project->path('composer.json')), true)['scripts']['ci-lint'])
        ->toBe(['phpstan', '@php vendor/bin/rector --dry-run']);
});

/**
 * A Laravel project whose packages come from the composer.json written here,
 * not from bindFakeComposer(), so a fix that edits it is seen by the re-check.
 *
 * @param  array<string,string>  $requireDev
 */
function rectorLaravelProject(array $requireDev, array $ciLint = ['@php vendor/bin/rector --dry-run']): FilesystemProject
{
    return makeProject(Profile::Laravel, ['composer.json' => json_encode([
        'name' => 'acme/app',
        'require-dev' => $requireDev,
        'scripts' => ['ci-lint' => $ciLint],
    ])]);
}

/**
 * @return array<string,mixed>
 */
function rectorComposerJson(FilesystemProject $project): array
{
    return json_decode((string) file_get_contents($project->path('composer.json')), true);
}

it('usesRector passes a Laravel project on Rector 2.9.5+ without driftingly/rector-laravel, which Rector bundles', function (string $rector): void {
    $check = makeCheck(UsesRectorCheck::class, rectorLaravelProject(['rector/rector' => $rector]));

    expect($check->check())->toBe(CheckResult::PASS);
})->with(['^2.9.5', '^2.10', '>=2.9.5 <3.0']);

it('usesRector still passes a Laravel project pinned below Rector 2.9.5 with driftingly/rector-laravel at the floor', function (string $rector): void {
    $check = makeCheck(UsesRectorCheck::class, rectorLaravelProject([
        'rector/rector' => $rector,
        'driftingly/rector-laravel' => '^2.7',
    ]));

    expect($check->check())->toBe(CheckResult::PASS);
})->with(['2.9.4', '>=2.9 <2.9.5']);

it('usesRector fails a Laravel project whose Rector constraint admits 2.9.5 while it requires driftingly/rector-laravel, naming the upgrade', function (string $rector): void {
    [$check, $collector] = makeCheckWithCollector(UsesRectorCheck::class, rectorLaravelProject([
        'rector/rector' => $rector,
        'driftingly/rector-laravel' => '^2.7',
    ]));

    expect($check->check())->toBe(CheckResult::FAIL)
        ->and(implode("\n", $collector->all()))
        ->toContain('driftingly/rector-laravel keeps rector/rector below 2.9.5')
        ->toContain('`composer remove driftingly/rector-laravel`, require rector/rector "^2.9.5", then `composer update rector/rector`');
})->with(['^2.9', '~2.9.0', '^2.9.5']);

it('usesRector fix drops driftingly/rector-laravel and raises rector/rector to ^2.9.5', function (string $rector): void {
    $project = rectorLaravelProject([
        'rector/rector' => $rector,
        'driftingly/rector-laravel' => '^2.7',
        'phpstan/phpstan' => '^2.0',
    ]);

    expect(makeCheck(UsesRectorCheck::class, $project)->fix())->toBe(CheckResult::PASS)
        ->and(rectorComposerJson($project)['require-dev'])
        ->toBe(['rector/rector' => '^2.9.5', 'phpstan/phpstan' => '^2.0']);
})->with(['^2.9', '~2.9.0', '^2.9.5']);

it('usesRector fix raises rector/rector where it is declared, and adds rector to ci-lint in the same pass', function (): void {
    $project = makeProject(Profile::Laravel, ['composer.json' => json_encode([
        'require' => ['rector/rector' => '^2.9'],
        'require-dev' => ['driftingly/rector-laravel' => '^2.7'],
        'scripts' => ['ci-lint' => ['phpstan']],
    ])]);

    expect(makeCheck(UsesRectorCheck::class, $project)->fix())->toBe(CheckResult::PASS);

    $composer = rectorComposerJson($project);

    expect($composer['require'])->toBe(['rector/rector' => '^2.9.5'])
        ->and($composer['require-dev'] ?? [])->toBe([])
        ->and($composer['scripts']['ci-lint'])->toBe(['phpstan', '@php vendor/bin/rector --dry-run']);
});

it('usesRector fails a Laravel project whose Rector constraint admits releases before 2.9.5 without driftingly/rector-laravel, and fix raises it', function (): void {
    $project = rectorLaravelProject(['rector/rector' => '^2.9']);
    [$check, $collector] = makeCheckWithCollector(UsesRectorCheck::class, $project);

    expect($check->check())->toBe(CheckResult::FAIL)
        ->and(implode("\n", $collector->all()))
        ->toContain('rector/rector constraint admits releases without the bundled Laravel rules: require "^2.9.5"');

    expect(makeCheck(UsesRectorCheck::class, $project)->fix())->toBe(CheckResult::PASS)
        ->and(rectorComposerJson($project)['require-dev'])->toBe(['rector/rector' => '^2.9.5']);
});

it('usesRector fails a Laravel project pinned below Rector 2.9.5 without driftingly/rector-laravel, and never adds it', function (): void {
    $project = rectorLaravelProject(['rector/rector' => '2.9.4']);
    [$check, $collector] = makeCheckWithCollector(UsesRectorCheck::class, $project);

    expect($check->check())->toBe(CheckResult::FAIL)
        ->and(implode("\n", $collector->all()))
        ->toContain('rector/rector is held below 2.9.5');

    // A pin is the project's own decision: fix neither moves it nor requires
    // the standalone package, which would keep it below the bundling Rector.
    expect(makeCheck(UsesRectorCheck::class, $project)->fix())->toBe(CheckResult::FAIL)
        ->and(rectorComposerJson($project)['require-dev'])->toBe(['rector/rector' => '2.9.4']);
});

it('usesRector fix leaves a Rector constraint beyond 2.x to the developer', function (): void {
    $requireDev = ['rector/rector' => '^2.9 || ^3.0', 'driftingly/rector-laravel' => '^2.7'];
    $project = rectorLaravelProject($requireDev);
    $check = makeCheck(UsesRectorCheck::class, $project);

    expect($check->fix())->toBe(CheckResult::FAIL)
        ->and(implode("\n", $check->getComments()))->toContain('so --fix leaves composer.json to you')
        ->and(rectorComposerJson($project)['require-dev'])->toBe($requireDev);
});

it('usesRector keeps the driftingly/rector-laravel floor below Rector 2.9.5 and points at the bundled alternative', function (): void {
    [$check, $collector] = makeCheckWithCollector(UsesRectorCheck::class, rectorLaravelProject([
        'rector/rector' => '2.9.4',
        'driftingly/rector-laravel' => '^2.6.1',
    ]));

    expect($check->check())->toBe(CheckResult::FAIL)
        ->and(implode("\n", $collector->all()))
        ->toContain('driftingly/rector-laravel constraint is too low: require "^2.7.0"')
        ->toContain('or drop it for rector/rector "^2.9.5"');
});
