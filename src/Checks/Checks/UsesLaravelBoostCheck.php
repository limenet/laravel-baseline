<?php

namespace Limenet\LaravelBaseline\Checks\Checks;

use Limenet\LaravelBaseline\Checks\AbstractFixableCheck;
use Limenet\LaravelBaseline\Enums\CheckResult;
use Limenet\LaravelBaseline\Support\JsonFile;

class UsesLaravelBoostCheck extends AbstractFixableCheck
{
    private const string BASELINE_PACKAGE = 'limenet/laravel-baseline';

    /**
     * Boost reads a missing or empty "skills" list as "skills are off", and
     * boost:update then never installs any. Any entry turns them on; the next
     * boost:update replaces the list with every skill it installed.
     */
    private const array INITIAL_SKILLS = ['updating-dependencies'];

    public function fix(bool $dry = false): CheckResult
    {
        if (!$this->checkComposerPackages('laravel/boost')) {
            return $dry ? CheckResult::FAIL : CheckResult::FAIL;
        }

        if (!$this->hasPostUpdateScript('boost:update')) {
            if ($dry) {
                return CheckResult::FAIL;
            }

            $this->addToComposerScript('post-update-cmd', '@php artisan boost:update');
        }

        $boostJsonFile = $this->path('boost.json');

        if (!file_exists($boostJsonFile)) {
            $this->addComment('Laravel Boost configuration missing: Create boost.json in project root');

            if ($dry) {
                return CheckResult::FAIL;
            }

            $boostConfig = [];
        } else {
            $boostConfig = json_decode(
                file_get_contents($boostJsonFile) ?: throw new \RuntimeException,
                true,
                flags: JSON_THROW_ON_ERROR,
            ) ?? [];
        }

        $requiredAgents = ['claude_code'];
        $disallowedAgents = ['copilot', 'junie'];
        $missingAgents = array_diff($requiredAgents, $boostConfig['agents'] ?? []);
        $presentDisallowedAgents = array_intersect($disallowedAgents, $boostConfig['agents'] ?? []);

        if ($missingAgents !== []) {
            $this->addComment('Laravel Boost v2 configuration incomplete: boost.json must include agents: '.implode(', ', $requiredAgents));

            if ($dry) {
                return CheckResult::FAIL;
            }
        }

        if ($presentDisallowedAgents !== []) {
            $this->addComment('Laravel Boost v2 configuration incomplete: boost.json must not include agents: '.implode(', ', $presentDisallowedAgents));

            if ($dry) {
                return CheckResult::FAIL;
            }
        }

        if (($boostConfig['guidelines'] ?? null) !== true) {
            $this->addComment('Laravel Boost v2 configuration incomplete: boost.json must set "guidelines": true');

            if ($dry) {
                return CheckResult::FAIL;
            }
        }

        if (($boostConfig['mcp'] ?? null) !== true) {
            $this->addComment('Laravel Boost v2 configuration incomplete: boost.json must set "mcp": true');

            if ($dry) {
                return CheckResult::FAIL;
            }
        }

        $skillsEnabled = ($boostConfig['skills'] ?? []) !== [];
        $baselineSelected = in_array(self::BASELINE_PACKAGE, $boostConfig['packages'] ?? [], true);

        if (!$skillsEnabled) {
            $this->addComment('Laravel Boost v2 configuration incomplete: boost.json has no "skills", so boost:update installs none: Run "php artisan boost:install --skills"');

            if ($dry) {
                return CheckResult::FAIL;
            }
        }

        if (!$baselineSelected) {
            $this->addComment('Laravel Boost v2 configuration incomplete: boost.json must include packages: '.self::BASELINE_PACKAGE);

            if ($dry) {
                return CheckResult::FAIL;
            }
        }

        if ($dry) {
            return CheckResult::PASS;
        }

        // Apply boost.json fix only if needed
        $alreadyCorrect = $missingAgents === []
            && $presentDisallowedAgents === []
            && ($boostConfig['guidelines'] ?? null) === true
            && ($boostConfig['mcp'] ?? null) === true
            && $skillsEnabled
            && $baselineSelected;

        if (!$alreadyCorrect) {
            $boostConfig['agents'] = array_values(array_diff(
                array_unique(array_merge($boostConfig['agents'] ?? [], $requiredAgents)),
                $disallowedAgents,
            ));
            $boostConfig['guidelines'] = true;
            $boostConfig['mcp'] = true;

            if (!$skillsEnabled) {
                $boostConfig['skills'] = self::INITIAL_SKILLS;
                // Unset means true to Boost, which adds its Laravel Cloud skill.
                $boostConfig['cloud'] ??= false;
            }

            if (!$baselineSelected) {
                $boostConfig['packages'] = [...($boostConfig['packages'] ?? []), self::BASELINE_PACKAGE];
            }

            JsonFile::write($boostJsonFile, $boostConfig, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        }

        return $this->fix(dry: true);
    }
}
