<?php

namespace Limenet\LaravelBaseline\Concerns;

use Limenet\LaravelBaseline\Checks\AbstractCheck;
use Limenet\LaravelBaseline\Project\Profile;
use Limenet\LaravelBaseline\Support\ComposerConflicts;

/**
 * @phpstan-require-extends AbstractCheck
 */
trait InteractsWithComposerConflicts
{
    /**
     * The project's own "conflict" entries. Empty for a package others install:
     * there they protect the consumer, whose versions our composer.lock says
     * nothing about.
     */
    protected function composerConflicts(): ComposerConflicts
    {
        $composerJson = $this->getComposerJson() ?? [];
        $conflicts = $composerJson['conflict'] ?? [];

        if (!is_array($conflicts) || !$this->isApplication($composerJson)) {
            $conflicts = [];
        }

        return new ComposerConflicts(
            array_filter($conflicts, is_string(...)),
            $this->lockedComposerVersions() ?? [],
        );
    }

    /**
     * A Laravel project is always the application itself; elsewhere the type
     * decides, and Composer reads a missing one as "library".
     *
     * @param  array<string,mixed>  $composerJson
     */
    private function isApplication(array $composerJson): bool
    {
        return $this->profile() === Profile::Laravel
            || in_array($composerJson['type'] ?? 'library', $this->policy()->strings('composerConflicts.applicationTypes'), true);
    }
}
