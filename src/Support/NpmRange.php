<?php

namespace Limenet\LaravelBaseline\Support;

use Composer\Semver\Constraint\Constraint;
use Composer\Semver\Constraint\ConstraintInterface;
use Composer\Semver\Constraint\MultiConstraint;
use Composer\Semver\VersionParser;

/**
 * Reads an npm version range as a Composer constraint. The two dialects look
 * alike but disagree on partial versions: `~1.2` stops at 1.3 in npm and at 2.0
 * in Composer, a bare `1.2` is every 1.2.x rather than 1.2.0, and `>1.2` starts
 * at 1.3.0. VersionParser also rejects ranges npm accepts, such as `^1.x`.
 *
 * The npm runner has the `semver` package for this.
 */
final class NpmRange
{
    private const COMPARATOR = '/^(>=|<=|>|<|=|~>|~|\^)?v?(\d+|[xX*])(?:\.(\d+|[xX*]))?(?:\.(\d+|[xX*]))?(-[0-9A-Za-z.-]+)?(?:\+[0-9A-Za-z.-]+)?$/';

    /**
     * Null for anything that is not a semver range: a dist-tag, an alias, a git
     * or file specifier.
     */
    public static function parse(string $range): ?ConstraintInterface
    {
        try {
            return MultiConstraint::create(
                array_map(self::parseSet(...), explode('||', $range)),
                false,
            );
        } catch (\UnexpectedValueException) {
            return null;
        }
    }

    /**
     * One side of a `||`: comparators that must all hold.
     */
    private static function parseSet(string $set): ConstraintInterface
    {
        $set = trim($set);

        if (preg_match('/^(\S+)\s+-\s+(\S+)$/', $set, $matches) === 1) {
            $set = ">={$matches[1]} <={$matches[2]}";
        }

        $set = (string) preg_replace('/(>=|<=|>|<|=|~>|~|\^)\s+/', '$1', $set);
        $comparators = preg_split('/\s+/', $set, flags: PREG_SPLIT_NO_EMPTY) ?: ['*'];

        return MultiConstraint::create(array_merge(...array_map(self::parseComparator(...), $comparators)));
    }

    /**
     * @return non-empty-list<Constraint>
     */
    private static function parseComparator(string $comparator): array
    {
        if (preg_match(self::COMPARATOR, $comparator, $matches, PREG_UNMATCHED_AS_NULL) !== 1) {
            throw new \UnexpectedValueException("Not an npm version comparator: {$comparator}");
        }

        $operator = $matches[1] ?? '';
        $major = self::number($matches[2]);
        $minor = $major === null ? null : self::number($matches[3]);
        $patch = $minor === null ? null : self::number($matches[4]);

        if ($major === null) {
            // `<*` and `>*` match nothing, which nobody writes on purpose.
            return in_array($operator, ['<', '>'], true)
                ? throw new \UnexpectedValueException("Empty npm range: {$comparator}")
                : [new Constraint('>=', '0.0.0.0-dev')];
        }

        $lowest = sprintf('%d.%d.%d', $major, $minor ?? 0, $patch ?? 0);

        // The first version after everything a partial version stands for.
        $next = $minor === null ? self::before($major + 1) : self::before($major, $minor + 1);

        if ($patch === null) {
            return match ($operator) {
                '>' => [new Constraint('>=', self::release($minor === null ? [$major + 1, 0] : [$major, $minor + 1]))],
                '>=' => [self::from($lowest)],
                '<' => [self::before($major, $minor ?? 0)],
                '<=' => [$next],
                '^' => [self::from($lowest), $major > 0 || $minor === null ? self::before($major + 1) : $next],
                default => [self::from($lowest), $next],
            };
        }

        $version = (new VersionParser)->normalize($lowest.($matches[5] ?? ''));

        return match ($operator) {
            '>', '>=', '<=' => [new Constraint($operator, $version)],
            '<' => [isset($matches[5]) ? new Constraint('<', $version) : self::before($major, (int) $minor, $patch)],
            '~', '~>' => [new Constraint('>=', $version), $next],
            '^' => [new Constraint('>=', $version), match (true) {
                $major > 0 => self::before($major + 1),
                $minor > 0 => $next,
                default => self::before(0, 0, $patch + 1),
            }],
            default => [new Constraint('==', $version)],
        };
    }

    private static function number(?string $part): ?int
    {
        return $part === null || !ctype_digit($part) ? null : (int) $part;
    }

    /**
     * @param  array{int,int}  $version
     */
    private static function release(array $version): string
    {
        return "{$version[0]}.{$version[1]}.0.0";
    }

    private static function from(string $version): Constraint
    {
        return new Constraint('>=', "{$version}.0");
    }

    /**
     * Excludes the version's own prereleases too, as npm's `<2.0.0-0` does.
     */
    private static function before(int $major, int $minor = 0, int $patch = 0): Constraint
    {
        return new Constraint('<', "{$major}.{$minor}.{$patch}.0-dev");
    }
}
