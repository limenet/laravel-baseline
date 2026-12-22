<?php

namespace Limenet\LaravelBaseline\Checks\Checks;

use Composer\Semver\Intervals;
use Composer\Semver\VersionParser;
use Limenet\LaravelBaseline\Checks\AbstractFixableCheck;
use Limenet\LaravelBaseline\Enums\CheckResult;
use Limenet\LaravelBaseline\Project\Profile;

class UsesRectorCheck extends AbstractFixableCheck
{
    private const RECTOR_LARAVEL = 'driftingly/rector-laravel';

    public static function profiles(): array
    {
        return Profile::cases();
    }

    public function fix(bool $dry = false): CheckResult
    {
        if (!$this->checkComposerPackages('rector/rector')) {
            return CheckResult::FAIL;
        }

        if ($this->composerPackageAllowsBelow('rector/rector', self::MIN_RECTOR)) {
            $this->addComment('rector/rector constraint is too low: require "^'.self::MIN_RECTOR.'" in composer.json — 2.9 moved the instanceOf and earlyReturn prepared sets into codeQuality and codingStyle, so below it the withPreparedSets() call this package requires leaves those rules out');

            return CheckResult::FAIL;
        }

        $fixed = false;

        // The Laravel rules only concern the Laravel rector.php this package
        // writes; elsewhere plain Rector is it.
        if ($this->profile() === Profile::Laravel && !$this->hasRectorLaravel($dry, $fixed)) {
            return CheckResult::FAIL;
        }

        if (!$this->checkComposerScript('ci-lint', 'rector')) {
            if ($dry) {
                return CheckResult::FAIL;
            }

            $this->addToComposerScript('ci-lint', '@php vendor/bin/rector --dry-run');
            $fixed = true;
        }

        return $fixed ? $this->fix(dry: true) : CheckResult::PASS;
    }

    /**
     * The RectorLaravel rules come bundled with rector/rector from
     * RECTOR_BUNDLES_LARAVEL on, which is where every project is headed: a
     * constraint that admits it has to start there and drop the standalone
     * package, or Composer keeps it below on account of the conflict. Only a
     * constraint capped below RECTOR_BUNDLES_LARAVEL still takes the
     * standalone package, at MIN_RECTOR_LARAVEL.
     */
    private function hasRectorLaravel(bool $dry, bool &$fixed): bool
    {
        $standalone = $this->project->hasComposerPackage(self::RECTOR_LARAVEL);

        if (!$this->rectorAdmitsBundledLaravel()) {
            return $this->hasStandaloneRectorLaravel($standalone);
        }

        $raiseFloor = $this->composerPackageAllowsBelow('rector/rector', self::RECTOR_BUNDLES_LARAVEL);

        if (!$standalone && !$raiseFloor) {
            return true;
        }

        if ($standalone) {
            $this->addComment(self::RECTOR_LARAVEL.' keeps rector/rector below '.self::RECTOR_BUNDLES_LARAVEL.', which bundles it and conflicts with the standalone package: run `composer remove '.self::RECTOR_LARAVEL.'`, require rector/rector "^'.self::RECTOR_BUNDLES_LARAVEL.'", then `composer update rector/rector` — the bundled rules keep the RectorLaravel namespace; hasRectorConfigWithConfiguredRules rewrites the one constant they renamed in rector.php');
        } else {
            $this->addComment('rector/rector constraint admits releases without the bundled Laravel rules: require "^'.self::RECTOR_BUNDLES_LARAVEL.'" in composer.json, then run `composer update rector/rector`');
        }

        $raisable = !$raiseFloor || $this->rectorConstraintIsRaisable();

        if (!$raisable) {
            // Removing the package alone would leave a floor that can still
            // resolve to a Rector without any Laravel rules.
            $this->addComment('rector/rector constraint is not a plain 2.x range, so --fix leaves composer.json to you');

            return false;
        }

        if ($dry) {
            return false;
        }

        // composer.json only, like every other package change this baseline
        // makes: composer.lock catches up on the next `composer update`.
        if ($standalone) {
            $this->removeComposerPackage(self::RECTOR_LARAVEL);
            $fixed = true;
        }

        if ($raiseFloor) {
            $this->raiseRectorConstraint();
            $fixed = true;
        }

        return true;
    }

    /**
     * A constraint capped below RECTOR_BUNDLES_LARAVEL pins Rector on purpose;
     * it keeps working with the standalone package, and this check does not
     * move it.
     */
    private function hasStandaloneRectorLaravel(bool $standalone): bool
    {
        if (!$standalone) {
            $this->addComment('rector/rector is held below '.self::RECTOR_BUNDLES_LARAVEL.', which would bundle the Laravel rules: require rector/rector "^'.self::RECTOR_BUNDLES_LARAVEL.'" in composer.json, or, to stay below it, require '.self::RECTOR_LARAVEL.' "^'.self::MIN_RECTOR_LARAVEL.'"');

            return false;
        }

        if ($this->composerPackageAllowsBelow(self::RECTOR_LARAVEL, self::MIN_RECTOR_LARAVEL)) {
            $this->addComment(self::RECTOR_LARAVEL.' constraint is too low: require "^'.self::MIN_RECTOR_LARAVEL.'" in composer.json, or drop it for rector/rector "^'.self::RECTOR_BUNDLES_LARAVEL.'", which bundles it — the rector.php this package writes targets the 2.6 API, where LaravelSetProvider is gone and its rules arrive through LaravelSetList::COMPOSER_BASED instead, and 2.7 limits the legacy event-string upgrade to event dispatcher calls, so StringToClassConstantRector no longer has to be skipped');

            return false;
        }

        return true;
    }

    /**
     * Whether the declared rector/rector constraint admits a release that
     * bundles the Laravel rules. A constraint composer.json does not declare
     * says nothing either way, so the standalone package stays required.
     */
    private function rectorAdmitsBundledLaravel(): bool
    {
        $constraint = $this->declaredComposerConstraint('rector/rector');

        if ($constraint === null) {
            return false;
        }

        $parser = new VersionParser;

        return Intervals::haveIntersections(
            $parser->parseConstraints($constraint),
            $parser->parseConstraints('>='.self::RECTOR_BUNDLES_LARAVEL),
        );
    }

    /**
     * Rewriting to ^RECTOR_BUNDLES_LARAVEL is only safe for a constraint inside
     * 2.x: one that also admits 3.x, or is anything more elaborate than a
     * range, would lose what it says.
     */
    private function rectorConstraintIsRaisable(): bool
    {
        $parser = new VersionParser;

        return Intervals::isSubsetOf(
            $parser->parseConstraints((string) $this->declaredComposerConstraint('rector/rector')),
            $parser->parseConstraints('^2.0'),
        );
    }

    private function raiseRectorConstraint(): void
    {
        $composerJson = $this->getComposerJson();

        if ($composerJson === null) {
            return;
        }

        foreach (['require', 'require-dev'] as $section) {
            if (isset($composerJson[$section]['rector/rector'])) {
                $composerJson[$section]['rector/rector'] = '^'.self::RECTOR_BUNDLES_LARAVEL;
            }
        }

        $this->writeComposerJson($composerJson);
    }
}
