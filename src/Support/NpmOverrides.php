<?php

namespace Limenet\LaravelBaseline\Support;

use Composer\Semver\Constraint\Constraint;
use Composer\Semver\Constraint\ConstraintInterface;
use Composer\Semver\Constraint\MultiConstraint;
use Composer\Semver\Intervals;
use Composer\Semver\VersionParser;

/**
 * Sorts the "overrides" of a package.json by whether they still do anything.
 * package-lock.json keeps the range every dependent declares, untouched by the
 * override, so it tells what npm would pick without it:
 *
 * - obsolete: every dependent would get a version the override allows anyway,
 *   or nothing depends on the package any more;
 * - unresolved: it still forces or holds back a version, or the lock file
 *   cannot tell.
 *
 * Mirrored by js/src/support/npm-overrides.ts; change both.
 */
final class NpmOverrides
{
    private const DEPENDENCY_TYPES = ['dependencies', 'devDependencies', 'optionalDependencies', 'peerDependencies'];

    /** @var list<NpmOverride> */
    private readonly array $overrides;

    /** @var array<string,array<string,mixed>> lock file location => entry */
    private readonly array $packages;

    /**
     * @param  array<array-key,mixed>  $packageJson
     * @param  array<array-key,mixed>|null  $lock  null without a readable package-lock.json
     */
    public function __construct(private readonly array $packageJson, ?array $lock)
    {
        $packages = $lock['packages'] ?? null;
        $this->packages = is_array($packages) ? array_filter($packages, is_array(...)) : [];

        $entries = self::flatten($packageJson['overrides'] ?? null);
        $targets = array_count_values(array_map(fn (array $entry): string => self::name(self::target($entry[0])), $entries));

        $this->overrides = array_map(
            // With several overrides for one package, dropping the redundant one
            // can hand its dependents to another.
            fn (array $entry): NpmOverride => $this->examine($entry[0], $entry[1], $targets[self::name(self::target($entry[0]))] === 1),
            $entries,
        );
    }

    /**
     * @return list<NpmOverride>
     */
    public function obsolete(): array
    {
        return array_values(array_filter($this->overrides, fn (NpmOverride $override): bool => $override->obsolete));
    }

    /**
     * @return list<NpmOverride>
     */
    public function unresolved(): array
    {
        return array_values(array_filter($this->overrides, fn (NpmOverride $override): bool => !$override->obsolete));
    }

    /**
     * The package.json without the obsolete overrides, nor any object they
     * leave empty.
     *
     * @return array<array-key,mixed>
     */
    public function withoutObsolete(): array
    {
        $packageJson = $this->packageJson;

        foreach ($this->obsolete() as $override) {
            $packageJson = self::remove($packageJson, ['overrides', ...$override->keys]);
        }

        return $packageJson;
    }

    /**
     * @param  array<array-key,mixed>  $data
     * @param  list<string>  $keys
     * @return array<array-key,mixed>
     */
    private static function remove(array $data, array $keys): array
    {
        $key = array_shift($keys);

        if ($keys !== [] && is_array($data[$key] ?? null)) {
            $data[$key] = self::remove($data[$key], $keys);
        }

        if ($keys === [] || $data[$key] === []) {
            unset($data[$key]);
        }

        return $data;
    }

    /**
     * @param  list<string>  $parents
     * @return list<array{non-empty-list<string>, string}>
     */
    private static function flatten(mixed $overrides, array $parents = []): array
    {
        $entries = [];

        foreach (is_array($overrides) ? $overrides : [] as $key => $value) {
            $keys = [...$parents, (string) $key];

            if (is_array($value)) {
                array_push($entries, ...self::flatten($value, $keys));
            } elseif (is_string($value) && $keys !== ['.']) {
                $entries[] = [$keys, $value];
            }
        }

        return $entries;
    }

    /**
     * The key naming the overridden package: "." stands for the one above it.
     *
     * @param  non-empty-list<string>  $keys
     */
    private static function target(array $keys): string
    {
        return $keys[array_key_last($keys)] === '.' ? $keys[count($keys) - 2] : $keys[array_key_last($keys)];
    }

    /**
     * A key without its version selector: `foo@^1` => `foo`.
     */
    private static function name(string $key): string
    {
        return (string) preg_replace('/(?<!^)@.*$/', '', $key);
    }

    /**
     * Whether a dependent would get a version the override allows without it.
     * npm keeps an installed version that satisfies the range and only ever
     * moves up from there; otherwise it can pick anything in the range.
     */
    private static function isRedundant(string $range, ?string $installed, ConstraintInterface $allowed): bool
    {
        $wanted = NpmRange::parse($range);

        if ($wanted === null) {
            return false;
        }

        if ($installed !== null) {
            try {
                $version = (new VersionParser)->normalize($installed);
            } catch (\UnexpectedValueException) {
                return false;
            }

            if ($wanted->matches(new Constraint('==', $version))) {
                $wanted = MultiConstraint::create([$wanted, new Constraint('>=', $version)]);
            }
        }

        return Intervals::isSubsetOf($wanted, $allowed);
    }

    private static function label(string $location): string
    {
        if ($location === '') {
            return 'this project';
        }

        $position = strrpos($location, 'node_modules/');

        return $position === false ? $location : substr($location, $position + strlen('node_modules/'));
    }

    /**
     * @param  non-empty-list<string>  $keys
     */
    private function examine(array $keys, string $value, bool $isOnlyOne): NpmOverride
    {
        $path = array_values(array_filter($keys, fn (string $key): bool => $key !== '.'));
        $package = self::name((string) array_pop($path));
        $allowed = NpmRange::parse($this->resolveReference($value));
        $hasSelector = array_filter($keys, fn (string $key): bool => self::name($key) !== $key) !== [];

        $obsolete = $this->packages !== [] && $isOnlyOne && !$hasSelector && $allowed !== null;
        $dependents = [];
        $installed = [];

        foreach ($this->scope(array_map(self::name(...), $path)) as $location) {
            foreach ($this->declaredRanges($location, $package) as [$range, $isOptionalPeer]) {
                $resolved = $this->resolve($location, $package);

                if ($resolved === null && $isOptionalPeer) {
                    continue;
                }

                $version = $resolved === null ? null : ($this->packages[$resolved]['version'] ?? null);
                $version = is_string($version) ? $version : null;

                $dependents[] = self::label($location)." {$range}";

                if ($version !== null) {
                    $installed[] = $version;
                }

                $obsolete = $obsolete && $allowed !== null && self::isRedundant($range, $version, $allowed);
            }
        }

        return new NpmOverride($keys, $value, array_values(array_unique($dependents)), array_values(array_unique($installed)), $obsolete);
    }

    /**
     * `$name` stands for whatever range the project itself declares for it.
     */
    private function resolveReference(string $value): string
    {
        if (!str_starts_with($value, '$')) {
            return $value;
        }

        foreach (self::DEPENDENCY_TYPES as $type) {
            $range = $this->packageJson[$type][substr($value, 1)] ?? null;

            if (is_string($range)) {
                return $range;
            }
        }

        return $value;
    }

    /**
     * The lock file entries an override applies to: all of them at the top
     * level, and below a parent every direct or indirect dependency of it.
     *
     * @param  list<string>  $parents
     * @return list<string>
     */
    private function scope(array $parents): array
    {
        $scope = array_map(strval(...), array_keys($this->packages));

        foreach ($parents as $parent) {
            $scope = $this->reachableFrom(array_values(array_filter(
                $scope,
                fn (string $location): bool => str_ends_with("/{$location}", "/node_modules/{$parent}"),
            )));
        }

        return $scope;
    }

    /**
     * @param  list<string>  $locations
     * @return list<string>
     */
    private function reachableFrom(array $locations): array
    {
        $queue = array_map($this->followLink(...), $locations);
        $seen = array_fill_keys($queue, true);

        while (($location = array_pop($queue)) !== null) {
            foreach (self::DEPENDENCY_TYPES as $type) {
                $dependencies = $this->packages[$location][$type] ?? null;

                foreach (array_keys(is_array($dependencies) ? $dependencies : []) as $name) {
                    $resolved = $this->resolve($location, (string) $name);

                    if ($resolved !== null && !isset($seen[$resolved])) {
                        $seen[$resolved] = true;
                        $queue[] = $resolved;
                    }
                }
            }
        }

        return array_map(strval(...), array_keys($seen));
    }

    /**
     * @return list<array{string, bool}> the range, and whether it is an optional peer's
     */
    private function declaredRanges(string $location, string $package): array
    {
        $entry = $this->packages[$location] ?? [];
        $ranges = [];

        foreach (self::DEPENDENCY_TYPES as $type) {
            $range = $entry[$type][$package] ?? null;

            if (is_string($range)) {
                $ranges[] = [$range, $type === 'peerDependencies' && ($entry['peerDependenciesMeta'][$package]['optional'] ?? false) === true];
            }
        }

        return $ranges;
    }

    /**
     * Where Node would find a package from a location: the closest
     * node_modules, walking up.
     */
    private function resolve(string $location, string $package): ?string
    {
        while (true) {
            $candidate = ltrim("{$location}/node_modules/{$package}", '/');

            if (isset($this->packages[$candidate])) {
                return $this->followLink($candidate);
            }

            if ($location === '') {
                return null;
            }

            $location = str_contains($location, '/') ? substr($location, 0, (int) strrpos($location, '/')) : '';
        }
    }

    /**
     * A workspace is a link in node_modules to the entry holding its data.
     */
    private function followLink(string $location): string
    {
        $target = $this->packages[$location]['resolved'] ?? null;

        return ($this->packages[$location]['link'] ?? false) === true && is_string($target) && isset($this->packages[$target])
            ? $target
            : $location;
    }
}
