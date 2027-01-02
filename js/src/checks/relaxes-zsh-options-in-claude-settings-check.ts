import { policy } from '../policy.js'
import type { CheckResult } from './check.js'
import { ClaudeSettingsCheck } from './claude-settings-check.js'

/**
 * Claude Code runs its commands in the developer's login shell but writes them
 * for bash. Under zsh an unmatched glob (`grep --include=*.ts`) aborts the
 * command and an unquoted `$CMD` is not split into words. The hook relaxes both
 * options for Claude's commands only, and does nothing when the shell is bash.
 */
export class RelaxesZshOptionsInClaudeSettingsCheck extends ClaudeSettingsCheck {
    static override readonly checkName = 'relaxesZshOptionsInClaudeSettings'

    fix(dry = false): CheckResult {
        return this.requireHook('SessionStart', policy().string('claude.zshOptionsHookCommand.shared'), dry)
    }
}
