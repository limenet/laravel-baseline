<?php

use Limenet\LaravelBaseline\Checks\Checks\DoesNotUseOnecentlinLaravelAdminerCheck;
use Limenet\LaravelBaseline\Enums\CheckResult;

it('doesNotUseOnecentlinLaravelAdminer passes without the old package', function (bool $hasFork): void {
    bindFakeComposer(['onecentlin/laravel-adminer' => false, 'limenet/laravel-adminer' => $hasFork]);
    $this->withTempBasePath(['composer.json' => json_encode(['require' => ['php' => '^8.5']])]);

    [$check, $collector] = makeCheckWithCollector(DoesNotUseOnecentlinLaravelAdminerCheck::class);
    expect($check->check())->toBe(CheckResult::PASS);
    expect($collector->all())->toBe([]);
})->with(['no Adminer' => false, 'the maintained fork' => true]);

it('doesNotUseOnecentlinLaravelAdminer fails with the commands to run', function (array $require): void {
    bindFakeComposer(['onecentlin/laravel-adminer' => true]);
    $this->withTempBasePath(['composer.json' => json_encode(['require' => $require])]);

    [$check, $collector] = makeCheckWithCollector(DoesNotUseOnecentlinLaravelAdminerCheck::class);
    expect($check->check())->toBe(CheckResult::FAIL);
    expect($collector->all())->toContain('Replace onecentlin/laravel-adminer with the maintained fork limenet/laravel-adminer: run `ddev composer remove --no-update onecentlin/laravel-adminer`, then `ddev composer require limenet/laravel-adminer`');
    expect($collector->all())->toContain('An existing config/adminer.php keeps its own middleware, which may let in every logged-in user: define the use-adminer gate and add "can:use-adminer" to the "adminer" middleware group in app/Http/Kernel.php, unless the group already checks a role or permission');
})->with([
    'a release' => [['php' => '^8.5', 'onecentlin/laravel-adminer' => '^8.0.3']],
    'pinned to a commit' => [['php' => '^8.5', 'onecentlin/laravel-adminer' => 'dev-master#a0c01e89ec644aea101c184042355a188bf6d080']],
    'no PHP constraint' => [['onecentlin/laravel-adminer' => '^8.0.3']],
]);

it('doesNotUseOnecentlinLaravelAdminer warns while the project allows a PHP version the fork does not support', function (): void {
    bindFakeComposer(['onecentlin/laravel-adminer' => true]);
    $this->withTempBasePath(['composer.json' => json_encode(['require' => ['php' => '^8.4', 'onecentlin/laravel-adminer' => '^8.0.3']])]);

    [$check, $collector] = makeCheckWithCollector(DoesNotUseOnecentlinLaravelAdminerCheck::class);
    expect($check->check())->toBe(CheckResult::WARN);
    expect($collector->all())->toBe(['Replace onecentlin/laravel-adminer with limenet/laravel-adminer once composer.json requires PHP "^8.5", which the new package needs']);
});
