<?php

namespace Limenet\LaravelBaseline\Support;

/**
 * The order of a JSON object's top-level keys.
 *
 * Sorting moves each `"key": value` as text and leaves the separators where they
 * are. Re-encoding the document would expand the short arrays Biome keeps on one
 * line, and `biome ci` would then reject the file.
 *
 * Mirrored by js/src/support/json-key-order.ts.
 */
final class JsonKeyOrder
{
    /**
     * @param  list<array{key: string, start: int, end: int}>  $members
     */
    private function __construct(
        private readonly string $source,
        private readonly array $members,
    ) {}

    /**
     * Null when the source is not a JSON object.
     */
    public static function parse(string $source): ?self
    {
        // Jsonc also reads comments, which neither composer nor npm accept.
        if (!json_decode($source) instanceof \stdClass) {
            return null;
        }

        $root = Jsonc::parse($source);

        return $root === null ? null : new self($source, $root->members);
    }

    /**
     * @return list<string>
     */
    public function keys(): array
    {
        return array_column($this->members, 'key');
    }

    /**
     * @return list<string>
     */
    public function duplicates(): array
    {
        $keys = $this->keys();

        return array_values(array_unique(array_diff_key($keys, array_unique($keys))));
    }

    /**
     * The document with its top-level keys in the given order. Keys the order
     * does not list follow alphabetically, those starting with "_" last — what
     * Biome's useSortedPackageJson does.
     *
     * @param  list<string>  $order
     */
    public function sorted(array $order): self
    {
        $positions = array_flip($order);
        $rank = static fn (string $key): int => $positions[$key]
            ?? count($order) + (str_starts_with($key, '_') ? 1 : 0);

        $sorted = $this->members;
        usort($sorted, static fn (array $a, array $b): int => $rank($a['key']) <=> $rank($b['key'])
            ?: strcmp($a['key'], $b['key']));

        $source = '';
        $offset = 0;
        $members = [];

        foreach ($this->members as $slot => $member) {
            $moved = $sorted[$slot];
            $source .= substr($this->source, $offset, $member['start'] - $offset);
            $start = strlen($source);
            $source .= substr($this->source, $moved['start'], $moved['end'] - $moved['start']);
            $members[] = ['key' => $moved['key'], 'start' => $start, 'end' => strlen($source)];
            $offset = $member['end'];
        }

        return new self($source.substr($this->source, $offset), $members);
    }

    public function source(): string
    {
        return $this->source;
    }
}
