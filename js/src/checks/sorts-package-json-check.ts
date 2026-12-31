import { policy } from '../policy.js'
import { JsonKeyOrder } from '../support/json-key-order.js'
import { type CheckResult, FixableCheck } from './check.js'

/** Keeps the top-level keys of package.json in the order the policy lists; nested keys are left alone. */
export class SortsPackageJsonCheck extends FixableCheck {
    static override readonly checkName = 'sortsPackageJson'

    fix(dry = false): CheckResult {
        const contents = this.project.read('package.json')

        if (contents === null) {
            // hasNpmScripts reports a missing package.json.
            return 'pass'
        }

        const current = JsonKeyOrder.parse(contents)

        if (current === undefined) {
            this.comment('Invalid package.json: It is not a valid JSON object, so its keys cannot be sorted')

            return 'fail'
        }

        const duplicates = current.duplicates()

        if (duplicates.length > 0) {
            this.comment(
                `Duplicate keys in package.json: Merge the repeated ${duplicates.map((key) => `"${key}"`).join(', ')}, since only the last one of each counts`,
            )

            return 'fail'
        }

        const sorted = current.sorted(policy().strings('manifestKeyOrder.packageJson'))
        const keys = sorted.keys()

        if (current.keys().every((key, index) => key === keys[index])) {
            return 'pass'
        }

        this.comment(`Unsorted keys in package.json: Order the top-level keys as ${keys.join(', ')}`)

        if (dry) {
            return 'fail'
        }

        this.project.write('package.json', sorted.source)

        return this.fix(true)
    }
}
