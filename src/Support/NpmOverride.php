<?php

namespace Limenet\LaravelBaseline\Support;

/**
 * One value in the "overrides" of a package.json, with what package-lock.json
 * says about the package it targets.
 */
final class NpmOverride
{
    /**
     * @param  non-empty-list<string>  $keys  the keys leading to the value, a trailing "." included
     * @param  list<string>  $dependents  the affected dependents with the range each declares, e.g. "vite ^4.43.0"
     * @param  list<string>  $installed  the versions those dependents resolve to
     */
    public function __construct(
        public readonly array $keys,
        public readonly string $value,
        public readonly array $dependents,
        public readonly array $installed,
        public readonly bool $obsolete,
    ) {}

    public function describe(): string
    {
        return implode(' > ', array_filter($this->keys, fn (string $key): bool => $key !== '.')).": {$this->value}";
    }
}
