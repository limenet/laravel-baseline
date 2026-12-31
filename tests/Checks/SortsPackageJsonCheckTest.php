<?php

use Limenet\LaravelBaseline\Checks\Checks\SortsPackageJsonCheck;
use Limenet\LaravelBaseline\Enums\CheckResult;
use Limenet\LaravelBaseline\Project\Profile;

it('sortsPackageJson names the file and the expected order', function (Profile $profile): void {
    $project = makeProject($profile, ['package.json' => '{"custom": 1, "scripts": {}, "name": "a"}']);

    [$check, $collector] = makeCheckWithCollector(SortsPackageJsonCheck::class, $project);

    expect($check->check())->toBe(CheckResult::FAIL)
        ->and($collector->all())->toBe(['Unsorted keys in package.json: Order the top-level keys as name, scripts, custom'])
        ->and(file_get_contents($project->path('package.json')))->toBe('{"custom": 1, "scripts": {}, "name": "a"}');
})->with([Profile::Php, Profile::WordPress]);

it('sortsPackageJson sorts the file of a Laravel project', function (): void {
    $this->withTempBasePath(['package.json' => '{"scripts": {}, "name": "a"}']);

    expect(makeCheck(SortsPackageJsonCheck::class)->fix())->toBe(CheckResult::PASS)
        ->and(file_get_contents(base_path('package.json')))->toBe('{"name": "a", "scripts": {}}');
});

it('sortsPackageJson passes without a comment when sorted or missing', function (array $files): void {
    [$check, $collector] = makeCheckWithCollector(SortsPackageJsonCheck::class, makeProject(Profile::Php, $files));

    expect($check->check())->toBe(CheckResult::PASS)
        ->and($collector->all())->toBe([]);
})->with([
    'sorted' => [['package.json' => '{"name": "a", "scripts": {}}']],
    'missing' => [['README.md' => '']],
]);

it('sortsPackageJson leaves a file it cannot sort safely alone', function (string $contents, string $comment): void {
    $project = makeProject(Profile::Php, ['package.json' => $contents]);

    [$check, $collector] = makeCheckWithCollector(SortsPackageJsonCheck::class, $project);

    expect($check->fix())->toBe(CheckResult::FAIL)
        ->and($collector->all())->toHaveCount(1)
        ->and($collector->all()[0])->toContain($comment)
        ->and(file_get_contents($project->path('package.json')))->toBe($contents);
})->with([
    'invalid JSON' => ['{"scripts": {}, "name": "a",}', 'Invalid package.json'],
    'duplicate key' => ['{"scripts": {}, "name": "a", "scripts": {"b": "c"}}', 'Duplicate keys in package.json: Merge the repeated "scripts"'],
]);
