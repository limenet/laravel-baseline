<?php

use Limenet\LaravelBaseline\Checks\Checks\SortsComposerJsonCheck;
use Limenet\LaravelBaseline\Enums\CheckResult;
use Limenet\LaravelBaseline\Project\Profile;

it('sortsComposerJson names the file and the expected order', function (Profile $profile): void {
    $project = makeProject($profile, ['composer.json' => '{"custom": 1, "scripts": {}, "name": "a"}']);

    [$check, $collector] = makeCheckWithCollector(SortsComposerJsonCheck::class, $project);

    expect($check->check())->toBe(CheckResult::FAIL)
        ->and($collector->all())->toBe(['Unsorted keys in composer.json: Order the top-level keys as name, scripts, custom'])
        ->and(file_get_contents($project->path('composer.json')))->toBe('{"custom": 1, "scripts": {}, "name": "a"}');
})->with([Profile::Php, Profile::WordPress]);

it('sortsComposerJson sorts the file of a Laravel project', function (): void {
    $this->withTempBasePath(['composer.json' => '{"scripts": {}, "name": "a"}']);

    expect(makeCheck(SortsComposerJsonCheck::class)->fix())->toBe(CheckResult::PASS)
        ->and(file_get_contents(base_path('composer.json')))->toBe('{"name": "a", "scripts": {}}');
});

it('sortsComposerJson passes without a comment when sorted or missing', function (array $files): void {
    [$check, $collector] = makeCheckWithCollector(SortsComposerJsonCheck::class, makeProject(Profile::Php, $files));

    expect($check->check())->toBe(CheckResult::PASS)
        ->and($collector->all())->toBe([]);
})->with([
    'sorted' => [['composer.json' => '{"name": "a", "scripts": {}}']],
    'missing' => [['README.md' => '']],
]);

it('sortsComposerJson leaves a file it cannot sort safely alone', function (string $contents, string $comment): void {
    $project = makeProject(Profile::Php, ['composer.json' => $contents]);

    [$check, $collector] = makeCheckWithCollector(SortsComposerJsonCheck::class, $project);

    expect($check->fix())->toBe(CheckResult::FAIL)
        ->and($collector->all())->toHaveCount(1)
        ->and($collector->all()[0])->toContain($comment)
        ->and(file_get_contents($project->path('composer.json')))->toBe($contents);
})->with([
    'invalid JSON' => ['{"scripts": {}, "name": "a",}', 'Invalid composer.json'],
    'duplicate key' => ['{"scripts": {}, "name": "a", "scripts": {"b": "c"}}', 'Duplicate keys in composer.json: Merge the repeated "scripts"'],
]);
