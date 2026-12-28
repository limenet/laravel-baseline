import { policy } from '../policy.js'
import { describeOverride, npmOverrides } from '../support/npm-overrides.js'
import { PeriodicCheck } from './periodic-check.js'

/**
 * The entries that still change what npm installs, or that package-lock.json
 * cannot settle. Whether that is still wanted is a question for a human; the
 * provably obsolete ones are DoesNotHaveObsoleteNpmOverridesCheck's.
 */
export class ReviewsNpmOverridesCheck extends PeriodicCheck {
    static override readonly checkName = 'reviewsNpmOverrides'

    override intervalDays(): number {
        return policy().number('npm.overridesReviewIntervalDays')
    }

    override isApplicable(): boolean {
        return npmOverrides(this.project).unresolved().length > 0
    }

    promptDescription(): string {
        return [
            'Re-evaluate whether these "overrides" in package.json are still needed:',
            ...npmOverrides(this.project)
                .unresolved()
                .map((override) => {
                    const installed =
                        override.installed.length === 0
                            ? 'not in package-lock.json'
                            : `installed: ${override.installed.join(', ')}`
                    const dependents =
                        override.dependents.length === 0
                            ? ''
                            : `; wanted by: ${override.dependents.join(', ')}`

                    return `  - ${describeOverride(override)} (${installed}${dependents})`
                }),
            'For each one, check whether upstream has fixed the reason it was added. If so, remove the entry, run `npm install` and run the tests.',
        ].join('\n')
    }
}
