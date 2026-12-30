<?php

namespace Limenet\LaravelBaseline\Checks\Checks;

use Limenet\LaravelBaseline\Checks\AbstractFixableCheck;
use Limenet\LaravelBaseline\Enums\CheckResult;
use Limenet\LaravelBaseline\Project\Profile;
use Limenet\LaravelBaseline\Support\JsonFile;

/**
 * @release-it/bumper re-serialises composer.json with JSON.stringify, which
 * expands the short arrays Biome keeps on one line, and release-it commits and
 * tags the result. `biome ci` then fails the tag pipeline. An after:bump hook
 * runs before release-it stages anything, so the formatted file is the one that
 * lands in the release commit.
 *
 * A project that does not install Biome is none of this check's business.
 */
class ReleaseItFormatsComposerJsonCheck extends AbstractFixableCheck
{
    public static function profiles(): array
    {
        return Profile::cases();
    }

    public function fix(bool $dry = false): CheckResult
    {
        if (!$this->usesBiome()) {
            return CheckResult::PASS;
        }

        $releaseItFile = $this->path('.release-it.json');

        if (!file_exists($releaseItFile)) {
            // Setting release-it up is usesReleaseIt's job; there is nothing to hook into yet.
            $this->addComment('No .release-it.json yet: set up release-it first (see usesReleaseIt)');

            return CheckResult::WARN;
        }

        $config = $this->getReleaseItConfig() ?? [];
        $hooks = (array) ($config['hooks']['after:bump'] ?? []);

        foreach ($hooks as $hook) {
            if (is_string($hook) && $this->formatsComposerJson($hook)) {
                return CheckResult::PASS;
            }
        }

        $command = $this->policy()->string('biome.composerJsonHook');
        $this->addComment('Missing after:bump hook in .release-it.json: @release-it/bumper rewrites composer.json in a format Biome rejects, so add "'.$command.'"');

        if ($dry) {
            return CheckResult::FAIL;
        }

        $config['hooks']['after:bump'] = [...array_values(array_filter($hooks, is_string(...))), $command];

        JsonFile::write($releaseItFile, $config);

        return $this->fix(dry: true);
    }

    private function usesBiome(): bool
    {
        // getPackageJson() comments on a missing file, which a passing check must not.
        if (!file_exists($this->path('package.json'))) {
            return false;
        }

        $packageJson = $this->getPackageJson() ?? [];
        $package = $this->policy()->string('biome.package');

        return isset($packageJson['dependencies'][$package]) || isset($packageJson['devDependencies'][$package]);
    }

    /**
     * Naming composer.json is not enough: a report-only Biome run, or a
     * `git add composer.json`, leaves the bumper's formatting in place.
     */
    private function formatsComposerJson(string $hook): bool
    {
        return str_contains($hook, 'composer.json')
            && preg_match('/\bbiome\b(?!\.)/', $hook) === 1
            && preg_match('/\s--(?:write|fix)(?=\s|$)/', $hook) === 1;
    }
}
