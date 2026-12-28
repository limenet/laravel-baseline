import { describeOverride, npmOverrides } from '../support/npm-overrides.js'
import { type CheckResult, FixableCheck } from './check.js'

/**
 * The entries package-lock.json proves obsolete. Those that still change what
 * npm installs need a human and belong to ReviewsNpmOverridesCheck.
 */
export class DoesNotHaveObsoleteNpmOverridesCheck extends FixableCheck {
    static override readonly checkName = 'doesNotHaveObsoleteNpmOverrides'

    fix(dry = false): CheckResult {
        const overrides = npmOverrides(this.project)
        const obsolete = overrides.obsolete()

        if (obsolete.length === 0) {
            return 'pass'
        }

        for (const override of obsolete) {
            const reason =
                override.dependents.length === 0
                    ? 'nothing in package-lock.json depends on it'
                    : `npm picks an allowed version without it: ${override.dependents.join(', ')}`

            this.comment(
                `Obsolete override in package.json: Remove "${describeOverride(override)}" from the "overrides" section, ${reason} (run \`npm install\` afterward to sync package-lock.json)`,
            )
        }

        if (dry) {
            return 'fail'
        }

        this.project.writeJson('package.json', overrides.withoutObsolete())

        return this.fix(true)
    }
}
