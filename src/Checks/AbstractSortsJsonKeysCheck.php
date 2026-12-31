<?php

namespace Limenet\LaravelBaseline\Checks;

use Limenet\LaravelBaseline\Enums\CheckResult;
use Limenet\LaravelBaseline\Project\Profile;
use Limenet\LaravelBaseline\Support\JsonKeyOrder;

/**
 * Keeps the top-level keys of a manifest in the order the policy lists.
 *
 * Only the top level: composer.lock's content hash ignores the order of those
 * keys but not of the ones nested in them, so sorting deeper would make a
 * current lock file look out of date.
 */
abstract class AbstractSortsJsonKeysCheck extends AbstractFixableCheck
{
    public static function profiles(): array
    {
        return Profile::cases();
    }

    public function fix(bool $dry = false): CheckResult
    {
        $path = $this->path($this->file());

        if (!file_exists($path)) {
            // Whether the project needs the file is another check's business.
            return CheckResult::PASS;
        }

        $current = JsonKeyOrder::parse((string) file_get_contents($path));

        if ($current === null) {
            $this->addComment("Invalid {$this->file()}: It is not a valid JSON object, so its keys cannot be sorted");

            return CheckResult::FAIL;
        }

        $duplicates = $current->duplicates();

        if ($duplicates !== []) {
            $this->addComment(sprintf(
                'Duplicate keys in %s: Merge the repeated %s, since only the last one of each counts',
                $this->file(),
                implode(', ', array_map(static fn (string $key): string => "\"{$key}\"", $duplicates)),
            ));

            return CheckResult::FAIL;
        }

        $sorted = $current->sorted($this->policy()->strings($this->policyKey()));

        if ($sorted->keys() === $current->keys()) {
            return CheckResult::PASS;
        }

        $this->addComment("Unsorted keys in {$this->file()}: Order the top-level keys as ".implode(', ', $sorted->keys()));

        if ($dry) {
            return CheckResult::FAIL;
        }

        file_put_contents($path, $sorted->source());

        return $this->fix(dry: true);
    }

    abstract protected function file(): string;

    /**
     * The policy entry listing the keys in order.
     */
    abstract protected function policyKey(): string;
}
