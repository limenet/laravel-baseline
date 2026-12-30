<?php

namespace Limenet\LaravelBaseline\Checks\Checks;

use Limenet\LaravelBaseline\Checks\AbstractClaudeSettingsCheck;
use Limenet\LaravelBaseline\Enums\CheckResult;
use Limenet\LaravelBaseline\Project\Profile;

/**
 * The npm half of `runsCiLintHookInClaudeSettings`, for a composer project that
 * lints its frontend too. Without a `ci-lint` npm script there is nothing to
 * hook: the command would only error every time Claude stops.
 */
class RunsNpmCiLintHookInClaudeSettingsCheck extends AbstractClaudeSettingsCheck
{
    public static function profiles(): array
    {
        return Profile::cases();
    }

    public function fix(bool $dry = false): CheckResult
    {
        if (!$this->hasCiLintNpmScript()) {
            return CheckResult::PASS;
        }

        return $this->requireStopHook($this->policy()->string('claude.ciLintHookCommand.shared'), $dry);
    }

    private function hasCiLintNpmScript(): bool
    {
        // getPackageJson() reports a missing file, which is not a finding here.
        $packageJson = is_file($this->path('package.json')) ? $this->getPackageJson() : null;
        $script = $packageJson['scripts']['ci-lint'] ?? null;

        return is_string($script) && trim($script) !== '';
    }
}
