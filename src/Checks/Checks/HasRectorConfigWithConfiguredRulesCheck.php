<?php

namespace Limenet\LaravelBaseline\Checks\Checks;

use Limenet\LaravelBaseline\Enums\CheckResult;
use Limenet\LaravelBaseline\Rector\AbstractRectorVisitor;
use Limenet\LaravelBaseline\Rector\RectorVisitorConfiguredRules;

class HasRectorConfigWithConfiguredRulesCheck extends AbstractHasRectorConfigCheck
{
    /**
     * The key RouteActionCallableRector reads its controller namespace from,
     * written out rather than through a constant: the standalone
     * driftingly/rector-laravel calls it NAMESPACE, the copy rector/rector
     * bundles from 2.9.5 calls it CONTROLLER_NAMESPACE, and a config naming
     * either one aborts under the other with "Undefined constant". The
     * namespace itself has to stay configured, since the bundled copy's
     * default was rewritten by Rector's scoper to RectorPrefix…\App\Http\Controllers.
     */
    private const NAMESPACE_KEY = "'namespace'";

    /**
     * RouteActionCallableRector::NAMESPACE, imported or written out in full.
     */
    private const NAMESPACE_CONSTANT = '/(?:\\\\?(?:\w+\\\\)+)?RouteActionCallableRector::NAMESPACE\b/';

    public function fix(bool $dry = false): CheckResult
    {
        $rectorFile = $this->path('rector.php');

        if (!file_exists($rectorFile)) {
            if ($dry) {
                return CheckResult::FAIL;
            }

            file_put_contents($rectorFile, "<?php\n\nuse Rector\\Config\\RectorConfig;\n\nreturn RectorConfig::configure();\n");
        }

        $result = $this->runVisitorOnRector($this->makeVisitor());
        $content = file_get_contents($rectorFile) ?: '';
        $namespaceConstant = preg_match(self::NAMESPACE_CONSTANT, $content) === 1;

        if ($result === null && !$namespaceConstant) {
            return CheckResult::PASS;
        }

        if ($namespaceConstant) {
            $this->addComment('RouteActionCallableRector::NAMESPACE in rector.php: replace it with its value, '.self::NAMESPACE_KEY.' — the rector-laravel bundled with rector/rector 2.9.5+ renamed the constant to CONTROLLER_NAMESPACE, so Rector aborts with "Undefined constant", while the literal key works with the bundled and the standalone package alike');
        }

        if ($dry) {
            return $result ?? CheckResult::FAIL;
        }

        if ($namespaceConstant) {
            file_put_contents($rectorFile, (string) preg_replace(self::NAMESPACE_CONSTANT, self::NAMESPACE_KEY, $content));
            $content = file_get_contents($rectorFile) ?: '';
        }

        if (!$this->configuresRule($content, 'RouteActionCallableRector')) {
            $this->appendToRectorChain($rectorFile, $this->fixCodeSnippet(), $this->fixImports());
        }

        $content = file_get_contents($rectorFile) ?: '';

        if (!$this->configuresRule($content, 'WhereToWhereLikeRector')) {
            $this->appendToRectorChain($rectorFile, '->withConfiguredRule(WhereToWhereLikeRector::class, [])');
        }

        return $this->fix(dry: true);
    }

    protected function makeVisitor(): AbstractRectorVisitor
    {
        return new RectorVisitorConfiguredRules($this->commentCollector, 'withConfiguredRule', [
            'RouteActionCallableRector',
            'WhereToWhereLikeRector',
        ]);
    }

    protected function fixCodeSnippet(): string
    {
        return '->withConfiguredRule(RouteActionCallableRector::class, ['.self::NAMESPACE_KEY." => 'App\\\\Http\\\\Controllers'])";
    }

    protected function fixImports(): array
    {
        return [
            'RectorLaravel\\Rector\\StaticCall\\RouteActionCallableRector',
            'RectorLaravel\\Rector\\MethodCall\\WhereToWhereLikeRector',
        ];
    }

    /**
     * Whether rector.php already has a withConfiguredRule() call for the rule,
     * imported or written out in full, so the fix appends only what is missing.
     */
    private function configuresRule(string $content, string $shortName): bool
    {
        return preg_match('/withConfiguredRule\(\s*(?:\\\\?(?:\w+\\\\)+)?'.$shortName.'::class\b/', $content) === 1;
    }
}
