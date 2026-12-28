<?php

namespace Limenet\LaravelBaseline\Checks\Checks;

use Carbon\CarbonInterval;
use Limenet\LaravelBaseline\Checks\AbstractPeriodicCheck;
use Limenet\LaravelBaseline\Concerns\InteractsWithNpmOverrides;
use Limenet\LaravelBaseline\Project\Profile;

/**
 * The entries that still change what npm installs, or that package-lock.json
 * cannot settle. Whether that is still wanted is a question for a human; the
 * provably obsolete ones are DoesNotHaveObsoleteNpmOverridesCheck's.
 */
class ReviewsNpmOverridesCheck extends AbstractPeriodicCheck
{
    use InteractsWithNpmOverrides;

    public static function profiles(): array
    {
        return Profile::cases();
    }

    public function interval(): CarbonInterval
    {
        return CarbonInterval::days($this->policy()->int('npm.overridesReviewIntervalDays'));
    }

    public function isApplicable(): bool
    {
        return $this->npmOverrides()->unresolved() !== [];
    }

    public function promptDescription(): string
    {
        $lines = ['Re-evaluate whether these "overrides" in package.json are still needed:'];

        foreach ($this->npmOverrides()->unresolved() as $override) {
            $lines[] = sprintf(
                '  - %s (%s%s)',
                $override->describe(),
                $override->installed === [] ? 'not in package-lock.json' : 'installed: '.implode(', ', $override->installed),
                $override->dependents === [] ? '' : '; wanted by: '.implode(', ', $override->dependents),
            );
        }

        $lines[] = 'For each one, check whether upstream has fixed the reason it was added. If so, remove the entry, run `npm install` and run the tests.';

        return implode("\n", $lines);
    }
}
