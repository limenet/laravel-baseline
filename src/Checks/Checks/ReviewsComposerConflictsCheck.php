<?php

namespace Limenet\LaravelBaseline\Checks\Checks;

use Carbon\CarbonInterval;
use Limenet\LaravelBaseline\Checks\AbstractPeriodicCheck;
use Limenet\LaravelBaseline\Concerns\InteractsWithComposerConflicts;
use Limenet\LaravelBaseline\Project\Profile;

/**
 * The entries composer.lock cannot settle. Whether upstream has fixed what
 * they work around is a question for a human; the provably obsolete ones are
 * DoesNotHaveObsoleteComposerConflictsCheck's.
 */
class ReviewsComposerConflictsCheck extends AbstractPeriodicCheck
{
    use InteractsWithComposerConflicts;

    public static function profiles(): array
    {
        return Profile::cases();
    }

    public function interval(): CarbonInterval
    {
        return CarbonInterval::days($this->policy()->int('composerConflicts.reviewIntervalDays'));
    }

    public function isApplicable(): bool
    {
        return $this->composerConflicts()->unresolved() !== [];
    }

    public function promptDescription(): string
    {
        $conflicts = $this->composerConflicts();
        $lines = ['Re-evaluate whether these "conflict" entries in composer.json are still needed:'];

        foreach ($conflicts->unresolved() as $package => $excluded) {
            $version = $conflicts->lockedVersion($package);
            $lines[] = sprintf('  - %s: %s (%s)', $package, $excluded, $version === null ? 'not in composer.lock' : "installed: {$version}");
        }

        $lines[] = 'For each one, check whether upstream has fixed the reason it was added. If so, remove the entry, run `ddev composer update <package> --with-dependencies` and run the tests.';

        return implode("\n", $lines);
    }
}
