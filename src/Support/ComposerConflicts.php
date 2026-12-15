<?php

namespace Limenet\LaravelBaseline\Support;

use Composer\Semver\Constraint\Constraint;
use Composer\Semver\Constraint\ConstraintInterface;
use Composer\Semver\Interval;
use Composer\Semver\Intervals;
use Composer\Semver\VersionParser;

/**
 * Sorts the "conflict" entries of a composer.json by whether they still do
 * anything, judged against the versions composer.lock installed:
 *
 * - obsolete: the installed version is past everything the entry excludes, so
 *   the release it was skipping has been superseded;
 * - unresolved: it still holds the package back, or nothing in the lock file
 *   can tell.
 *
 * An entry that only excludes everything below a version (`<6.4.12`), or every
 * version (`*`), is in neither list: it is a deliberate floor or ban rather
 * than a workaround, and no later release makes it outdated.
 */
final class ComposerConflicts
{
    /**
     * @param  array<string,string>  $conflicts  package => excluded versions
     * @param  array<string,string>  $lockedVersions  package => installed version
     */
    public function __construct(
        private readonly array $conflicts,
        private readonly array $lockedVersions,
    ) {}

    /**
     * @return array<string,string> package => excluded versions
     */
    public function obsolete(): array
    {
        return array_filter(
            $this->conflicts,
            fn (string $excluded, string $package): bool => $this->isObsolete($package, $excluded) === true,
            ARRAY_FILTER_USE_BOTH,
        );
    }

    /**
     * @return array<string,string> package => excluded versions
     */
    public function unresolved(): array
    {
        return array_filter(
            $this->conflicts,
            fn (string $excluded, string $package): bool => $this->isObsolete($package, $excluded) === false,
            ARRAY_FILTER_USE_BOTH,
        );
    }

    public function lockedVersion(string $package): ?string
    {
        return $this->lockedVersions[strtolower($package)] ?? null;
    }

    /**
     * Null when the question does not apply: a floor, a ban, or a constraint
     * that cannot be parsed, which Composer itself reports.
     */
    private function isObsolete(string $package, string $excluded): ?bool
    {
        try {
            $constraint = (new VersionParser)->parseConstraints($excluded);
        } catch (\UnexpectedValueException) {
            return null;
        }

        $intervals = Intervals::get($constraint);
        $hasFloor = $constraint->matches(new Constraint('==', (string) Interval::fromZero()->getVersion()));

        if ($hasFloor && count($intervals['numeric']) === 1) {
            return null;
        }

        // A branch (`dev-main`) has no place in the version order.
        if ($intervals['branches']['names'] !== [] || !$this->isPast($package, $constraint)) {
            return false;
        }

        // `<7.0 || 7.3.1` with 7.4 installed: the skipped release is behind us,
        // but deleting the entry would take the floor with it.
        return $hasFloor ? null : true;
    }

    /**
     * Whether nothing from the installed version upwards is excluded.
     */
    private function isPast(string $package, ConstraintInterface $excluded): bool
    {
        $version = $this->lockedVersion($package);

        if ($version === null || VersionParser::parseStability($version) === 'dev') {
            return false;
        }

        try {
            $installedOrNewer = new Constraint('>=', (new VersionParser)->normalize($version));
        } catch (\UnexpectedValueException) {
            return false;
        }

        return !Intervals::haveIntersections($installedOrNewer, $excluded);
    }
}
