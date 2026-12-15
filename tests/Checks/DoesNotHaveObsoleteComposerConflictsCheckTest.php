<?php

use Limenet\LaravelBaseline\Checks\Checks\DoesNotHaveObsoleteComposerConflictsCheck;
use Limenet\LaravelBaseline\Enums\CheckResult;
use Limenet\LaravelBaseline\Project\Profile;

function paratestLock(string $version): string
{
    return (string) json_encode(['packages' => [], 'packages-dev' => [['name' => 'brianium/paratest', 'version' => $version]]]);
}

it('doesNotHaveObsoleteComposerConflicts passes without conflicts', function (): void {
    $this->withTempBasePath(['composer.json' => json_encode(['type' => 'project'])]);

    expect(makeCheck(DoesNotHaveObsoleteComposerConflictsCheck::class)->check())->toBe(CheckResult::PASS);
});

it('doesNotHaveObsoleteComposerConflicts passes when there is no composer.lock to prove anything', function (): void {
    $this->withTempBasePath(['composer.json' => json_encode(['conflict' => ['brianium/paratest' => '7.26.1']])]);

    expect(makeCheck(DoesNotHaveObsoleteComposerConflictsCheck::class)->check())->toBe(CheckResult::PASS);
});

it('doesNotHaveObsoleteComposerConflicts names the entry and the installed version', function (): void {
    $this->withTempBasePath([
        'composer.json' => json_encode(['conflict' => ['brianium/paratest' => '7.26.1']]),
        'composer.lock' => paratestLock('v7.29.0'),
    ]);

    [$check, $collector] = makeCheckWithCollector(DoesNotHaveObsoleteComposerConflictsCheck::class);

    expect($check->check())->toBe(CheckResult::FAIL)
        ->and($collector->all())->toBe(['Obsolete conflict in composer.json: Remove "brianium/paratest": "7.26.1" from the "conflict" section, v7.29.0 is already installed (run `composer update --lock` afterward to sync composer.lock)']);
});

it('doesNotHaveObsoleteComposerConflicts leaves packages others install alone', function (array $composer, CheckResult $expected): void {
    $project = makeProject(Profile::Php, [
        'composer.json' => json_encode([...$composer, 'conflict' => ['brianium/paratest' => '7.26.1']]),
        'composer.lock' => paratestLock('v7.29.0'),
    ]);

    expect(makeCheck(DoesNotHaveObsoleteComposerConflictsCheck::class, $project)->check())->toBe($expected);
})->with([
    'library' => [['type' => 'library'], CheckResult::PASS],
    'no type, which Composer reads as library' => [[], CheckResult::PASS],
    'bundle' => [['type' => 'symfony-bundle'], CheckResult::PASS],
    'project' => [['type' => 'project'], CheckResult::FAIL],
    'theme' => [['type' => 'wordpress-theme'], CheckResult::FAIL],
]);

it('doesNotHaveObsoleteComposerConflicts fix removes only the obsolete entries', function (): void {
    $project = makeProject(Profile::WordPress, [
        'composer.json' => json_encode([
            'type' => 'project',
            'conflict' => ['acme/capped' => '>=8.0', 'brianium/paratest' => '7.26.1', 'symfony/cache' => '<6.4.12'],
        ]),
        'composer.lock' => paratestLock('v7.29.0'),
    ]);

    expect(makeCheck(DoesNotHaveObsoleteComposerConflictsCheck::class, $project)->fix())->toBe(CheckResult::PASS)
        ->and(json_decode((string) file_get_contents($project->path('composer.json')), true)['conflict'])
        ->toBe(['acme/capped' => '>=8.0', 'symfony/cache' => '<6.4.12']);
});

it('doesNotHaveObsoleteComposerConflicts fix drops an emptied conflict section', function (): void {
    $project = makeProject(Profile::Php, [
        'composer.json' => json_encode(['type' => 'project', 'conflict' => ['brianium/paratest' => '7.26.1']]),
        'composer.lock' => paratestLock('v7.29.0'),
    ]);

    expect(makeCheck(DoesNotHaveObsoleteComposerConflictsCheck::class, $project)->fix())->toBe(CheckResult::PASS)
        ->and(json_decode((string) file_get_contents($project->path('composer.json')), true))->toBe(['type' => 'project']);
});
