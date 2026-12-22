<?php

use Limenet\LaravelBaseline\Checks\Checks\HasRectorConfigWithConfiguredRulesCheck;
use Limenet\LaravelBaseline\Enums\CheckResult;
use Limenet\LaravelBaseline\Project\Profile;

$validRector = <<<'PHP'
<?php
use Rector\Config\RectorConfig;
use RectorLaravel\Set\LaravelSetProvider;
use RectorLaravel\Rector\ClassMethod\AddGenericReturnTypeToRelationsRector;
use Limenet\LaravelBaseline\Rector\LaravelBaselineSetList;
use RectorLaravel\Rector\Route\RouteActionCallableRector;
use RectorLaravel\Rector\MethodCall\WhereToWhereLikeRector;

return static function (RectorConfig $config): void {
    $config
        ->withPaths([__DIR__.'/app', __DIR__.'/database', __DIR__.'/routes', __DIR__.'/tests'])
        ->withComposerBased(phpunit: true, symfony: true, laravel: true)
        ->withPreparedSets(deadCode: true, codeQuality: true, codingStyle: true, typeDeclarations: true, privatization: true)
        ->withPhpSets()
        ->withAttributesSets()
        ->withImportNames(importShortClasses: false)
        ->withRules([AddGenericReturnTypeToRelationsRector::class])
        ->withSets([LaravelBaselineSetList::REMOVE_DEFAULT_DOCBLOCKS])
        ->withConfiguredRule(RouteActionCallableRector::class, ['namespace' => 'App\Http\Controllers'])
        ->withConfiguredRule(WhereToWhereLikeRector::class, [WhereToWhereLikeRector::USING_POSTGRES_DRIVER => false]);
    $config->withSetProviders(LaravelSetProvider::class);
};
PHP;

it('hasRectorConfigWithConfiguredRules fails when rector.php is missing', function (): void {
    bindFakeComposer([]);
    $this->withTempBasePath(['composer.json' => json_encode(['name' => 'tmp'])]);

    expect(makeCheck(HasRectorConfigWithConfiguredRulesCheck::class)->check())->toBe(CheckResult::FAIL);
});

it('hasRectorConfigWithConfiguredRules fails when withConfiguredRule calls are missing', function (): void {
    bindFakeComposer([]);
    $rector = <<<'PHP'
<?php
use Rector\Config\RectorConfig;
return static function (RectorConfig $config): void {
    $config->withPhpSets();
};
PHP;
    $this->withTempBasePath(['rector.php' => $rector, 'composer.json' => json_encode(['name' => 'tmp'])]);

    $check = makeCheck(HasRectorConfigWithConfiguredRulesCheck::class);
    expect($check->check())->toBe(CheckResult::FAIL);
    expect($check->getComments()[0])->toContain('withConfiguredRule()')->toContain('RouteActionCallableRector');
});

it('hasRectorConfigWithConfiguredRules fails when only one rule is configured', function (): void {
    bindFakeComposer([]);
    $rector = <<<'PHP'
<?php
use Rector\Config\RectorConfig;
use RectorLaravel\Rector\Route\RouteActionCallableRector;
return static function (RectorConfig $config): void {
    $config->withConfiguredRule(RouteActionCallableRector::class, [RouteActionCallableRector::NAMESPACE => 'App\Http\Controllers']);
};
PHP;
    $this->withTempBasePath(['rector.php' => $rector, 'composer.json' => json_encode(['name' => 'tmp'])]);

    $check = makeCheck(HasRectorConfigWithConfiguredRulesCheck::class);
    expect($check->check())->toBe(CheckResult::FAIL);
    expect($check->getComments()[0])->toContain('withConfiguredRule()')->toContain('WhereToWhereLikeRector');
});

it('hasRectorConfigWithConfiguredRules passes when both rules are configured', function () use ($validRector): void {
    bindFakeComposer([]);
    $this->withTempBasePath(['rector.php' => $validRector, 'composer.json' => json_encode(['name' => 'tmp'])]);

    expect(makeCheck(HasRectorConfigWithConfiguredRulesCheck::class)->check())->toBe(CheckResult::PASS);
});

/**
 * A rector.php that configures both rules, its RouteActionCallableRector
 * namespace keyed by $key.
 */
function configuredRulesRector(string $key): string
{
    return <<<PHP
<?php

use Rector\\Config\\RectorConfig;
use RectorLaravel\\Rector\\MethodCall\\WhereToWhereLikeRector;
use RectorLaravel\\Rector\\StaticCall\\RouteActionCallableRector;

return RectorConfig::configure()
    ->withConfiguredRule(RouteActionCallableRector::class, [{$key} => 'App\\Http\\Controllers'])
    ->withConfiguredRule(WhereToWhereLikeRector::class, []);

PHP;
}

it('hasRectorConfigWithConfiguredRules fails on RouteActionCallableRector::NAMESPACE, which the bundled rector-laravel renamed', function (string $key): void {
    $project = makeProject(Profile::Laravel, ['rector.php' => configuredRulesRector($key)]);
    [$check, $collector] = makeCheckWithCollector(HasRectorConfigWithConfiguredRulesCheck::class, $project);

    expect($check->check())->toBe(CheckResult::FAIL)
        ->and(implode("\n", $collector->all()))
        ->toContain("RouteActionCallableRector::NAMESPACE in rector.php: replace it with its value, 'namespace'")
        ->toContain('CONTROLLER_NAMESPACE');
})->with([
    'imported' => 'RouteActionCallableRector::NAMESPACE',
    'fully qualified' => '\RectorLaravel\Rector\StaticCall\RouteActionCallableRector::NAMESPACE',
]);

it('hasRectorConfigWithConfiguredRules fix replaces RouteActionCallableRector::NAMESPACE with the literal key and appends nothing', function (string $key): void {
    $project = makeProject(Profile::Laravel, ['rector.php' => configuredRulesRector($key)]);

    expect(makeCheck(HasRectorConfigWithConfiguredRulesCheck::class, $project)->fix())->toBe(CheckResult::PASS)
        ->and((string) file_get_contents($project->path('rector.php')))->toBe(configuredRulesRector("'namespace'"));
})->with([
    'imported' => 'RouteActionCallableRector::NAMESPACE',
    'fully qualified' => '\RectorLaravel\Rector\StaticCall\RouteActionCallableRector::NAMESPACE',
]);

it('hasRectorConfigWithConfiguredRules accepts the literal key and the bundled CONTROLLER_NAMESPACE', function (string $key): void {
    $project = makeProject(Profile::Laravel, ['rector.php' => configuredRulesRector($key)]);

    expect(makeCheck(HasRectorConfigWithConfiguredRulesCheck::class, $project)->check())->toBe(CheckResult::PASS);
})->with(["'namespace'", 'RouteActionCallableRector::CONTROLLER_NAMESPACE']);

it('hasRectorConfigWithConfiguredRules fix appends only the rule that is missing', function (): void {
    $project = makeProject(Profile::Laravel, ['rector.php' => <<<'PHP'
<?php

use Rector\Config\RectorConfig;
use RectorLaravel\Rector\StaticCall\RouteActionCallableRector;

return RectorConfig::configure()
    ->withConfiguredRule(RouteActionCallableRector::class, ['namespace' => 'App\Http\Controllers']);

PHP]);

    expect(makeCheck(HasRectorConfigWithConfiguredRulesCheck::class, $project)->fix())->toBe(CheckResult::PASS);

    $written = (string) file_get_contents($project->path('rector.php'));

    expect(substr_count($written, 'withConfiguredRule(RouteActionCallableRector::class'))->toBe(1)
        ->and(substr_count($written, 'withConfiguredRule(WhereToWhereLikeRector::class'))->toBe(1);
});

it('hasRectorConfigWithConfiguredRules fix writes the literal namespace key', function (): void {
    $project = makeProject(Profile::Laravel, ['composer.json' => json_encode(['name' => 'tmp'])]);

    expect(makeCheck(HasRectorConfigWithConfiguredRulesCheck::class, $project)->fix())->toBe(CheckResult::PASS);

    expect((string) file_get_contents($project->path('rector.php')))
        ->toContain("withConfiguredRule(RouteActionCallableRector::class, ['namespace' => 'App\\Http\\Controllers'])")
        ->toContain('use RectorLaravel\Rector\StaticCall\RouteActionCallableRector;')
        ->not->toContain('::NAMESPACE');
});
