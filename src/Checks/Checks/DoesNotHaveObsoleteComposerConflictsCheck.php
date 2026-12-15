<?php

namespace Limenet\LaravelBaseline\Checks\Checks;

use Limenet\LaravelBaseline\Checks\AbstractFixableCheck;
use Limenet\LaravelBaseline\Concerns\InteractsWithComposerConflicts;
use Limenet\LaravelBaseline\Enums\CheckResult;
use Limenet\LaravelBaseline\Project\Profile;

/**
 * The entries composer.lock proves obsolete. Those that still hold a package
 * back need a human and belong to ReviewsComposerConflictsCheck.
 */
class DoesNotHaveObsoleteComposerConflictsCheck extends AbstractFixableCheck
{
    use InteractsWithComposerConflicts;

    public static function profiles(): array
    {
        return Profile::cases();
    }

    public function fix(bool $dry = false): CheckResult
    {
        $conflicts = $this->composerConflicts();
        $obsolete = $conflicts->obsolete();

        if ($obsolete === []) {
            return CheckResult::PASS;
        }

        foreach ($obsolete as $package => $excluded) {
            $this->addComment(sprintf(
                'Obsolete conflict in composer.json: Remove "%s": "%s" from the "conflict" section, %s is already installed (run `composer update --lock` afterward to sync composer.lock)',
                $package,
                $excluded,
                $conflicts->lockedVersion($package),
            ));
        }

        if ($dry) {
            return CheckResult::FAIL;
        }

        $this->removeComposerConflicts(array_keys($obsolete));

        return $this->fix(dry: true);
    }

    /**
     * @param  list<string>  $packages
     */
    private function removeComposerConflicts(array $packages): void
    {
        $composerJson = $this->getComposerJson();

        if ($composerJson === null) {
            return;
        }

        $composerJson['conflict'] = array_diff_key($composerJson['conflict'], array_flip($packages));

        if ($composerJson['conflict'] === []) {
            unset($composerJson['conflict']);
        }

        $this->writeComposerJson($composerJson);
    }
}
