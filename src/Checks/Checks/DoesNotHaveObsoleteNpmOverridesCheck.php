<?php

namespace Limenet\LaravelBaseline\Checks\Checks;

use Limenet\LaravelBaseline\Checks\AbstractFixableCheck;
use Limenet\LaravelBaseline\Concerns\InteractsWithNpmOverrides;
use Limenet\LaravelBaseline\Enums\CheckResult;
use Limenet\LaravelBaseline\Project\Profile;

/**
 * The entries package-lock.json proves obsolete. Those that still change what
 * npm installs need a human and belong to ReviewsNpmOverridesCheck.
 */
class DoesNotHaveObsoleteNpmOverridesCheck extends AbstractFixableCheck
{
    use InteractsWithNpmOverrides;

    public static function profiles(): array
    {
        return Profile::cases();
    }

    public function fix(bool $dry = false): CheckResult
    {
        $overrides = $this->npmOverrides();
        $obsolete = $overrides->obsolete();

        if ($obsolete === []) {
            return CheckResult::PASS;
        }

        foreach ($obsolete as $override) {
            $this->addComment(sprintf(
                'Obsolete override in package.json: Remove "%s" from the "overrides" section, %s (run `npm install` afterward to sync package-lock.json)',
                $override->describe(),
                $override->dependents === []
                    ? 'nothing in package-lock.json depends on it'
                    : 'npm picks an allowed version without it: '.implode(', ', $override->dependents),
            ));
        }

        if ($dry) {
            return CheckResult::FAIL;
        }

        $this->writePackageJson($overrides->withoutObsolete());

        return $this->fix(dry: true);
    }
}
