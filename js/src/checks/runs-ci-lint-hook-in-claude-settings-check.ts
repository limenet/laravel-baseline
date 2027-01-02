import { policy } from '../policy.js'
import type { CheckResult } from './check.js'
import { ClaudeSettingsCheck } from './claude-settings-check.js'

export class RunsCiLintHookInClaudeSettingsCheck extends ClaudeSettingsCheck {
    static override readonly checkName = 'runsCiLintHookInClaudeSettings'

    fix(dry = false): CheckResult {
        // The npm command; `ddev composer run ci-lint` is the PHP runner's to require.
        return this.requireHook('Stop', policy().string('claude.ciLintHookCommand.shared'), dry)
    }
}
