<?php

namespace Limenet\LaravelBaseline\Checks\Checks;

use Limenet\LaravelBaseline\Checks\AbstractClaudeSettingsCheck;
use Limenet\LaravelBaseline\Enums\CheckResult;
use Limenet\LaravelBaseline\Project\Profile;

/**
 * Claude Code runs its commands in the developer's login shell but writes them
 * for bash. Under zsh an unmatched glob (`grep --include=*.php`) aborts the
 * command and an unquoted `$CMD` is not split into words. The hook relaxes both
 * options for Claude's commands only, and does nothing when the shell is bash.
 */
class RelaxesZshOptionsInClaudeSettingsCheck extends AbstractClaudeSettingsCheck
{
    public static function profiles(): array
    {
        return Profile::cases();
    }

    public function fix(bool $dry = false): CheckResult
    {
        return $this->requireHook('SessionStart', $this->policy()->string('claude.zshOptionsHookCommand.shared'), $dry);
    }
}
