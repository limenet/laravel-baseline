<?php

namespace Limenet\LaravelBaseline\Checks\Checks;

use Limenet\LaravelBaseline\Checks\AbstractFixableCheck;
use Limenet\LaravelBaseline\Enums\CheckResult;
use Limenet\LaravelBaseline\Project\Profile;
use Limenet\LaravelBaseline\Support\Jsonc;
use Limenet\LaravelBaseline\Support\JsoncNode;

/**
 * The `ci-lint` npm script must let Biome fix what it can on a developer's
 * machine and only report in CI. A plain `biome ci` never fixes anything; a
 * plain `biome check --write` fixes CI's own checkout, passes, and throws the
 * fixes away, so unformatted code gets through.
 *
 * A project that does not install Biome is none of this check's business.
 *
 * The fix rewrites a Biome command that stands on its own between `&&`, keeping
 * its paths and the rest of the script. Anything else — other options, which
 * `biome ci` may not accept, or a detour through another npm script — is only
 * reported. It edits the one string in place, because re-encoding package.json
 * would fight Biome over its formatting.
 */
class BiomeFixesInCiLintCheck extends AbstractFixableCheck
{
    private const FILE = 'package.json';

    /**
     * Arguments of a single command: no shell operator or substitution.
     */
    private const ARGUMENTS = '((?:\s+[^\s;&|<>()$`]+)*)';

    /**
     * Biome as a command or a path to it, but not `biome.json`.
     */
    private const MENTIONS_BIOME = '/\bbiome\b(?!\.)/';

    public static function profiles(): array
    {
        return Profile::cases();
    }

    public function fix(bool $dry = false): CheckResult
    {
        $file = $this->path(self::FILE);

        if (!file_exists($file)) {
            return CheckResult::PASS;
        }

        $contents = (string) file_get_contents($file);
        $root = Jsonc::parse($contents);

        if ($root?->kind !== JsoncNode::OBJECT) {
            $this->addComment(self::FILE.' is not valid JSON');

            return CheckResult::FAIL;
        }

        $package = $this->policy()->string('biome.package');

        if ($root->get('dependencies')?->get($package) === null && $root->get('devDependencies')?->get($package) === null) {
            return CheckResult::PASS;
        }

        $node = $root->get('scripts')?->get('ci-lint');
        $script = is_string($node?->value) ? $node->value : '';

        if ($this->isStandard($script)) {
            return CheckResult::PASS;
        }

        $fixed = $this->rewrite($script);

        $this->addComment(sprintf(
            'The ci-lint script in %s %s: %s',
            self::FILE,
            $this->problem($script),
            $fixed !== null
                ? "change it to \"{$fixed}\""
                : "run Biome in it as \"{$this->conditional('')}\"",
        ));

        if ($dry || $fixed === null || $node === null) {
            return CheckResult::FAIL;
        }

        $literal = json_encode($fixed, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

        file_put_contents($file, substr_replace($contents, $literal, $node->start, $node->end - $node->start));

        return $this->fix(dry: true);
    }

    /**
     * Whether the script holds the conditional and runs Biome nowhere else.
     */
    private function isStandard(string $script): bool
    {
        $pattern = '/(?<![\w-])if\s+\[\s+"\$CI"\s+=\s+(?:true|"true")\s+\]\s*;\s*then\s+'
            .$this->command('biome.ciLint.check').self::ARGUMENTS
            .'\s*;\s*else\s+'
            .$this->command('biome.ciLint.fix').self::ARGUMENTS
            .'\s*;\s*fi\b/';

        $rest = preg_replace($pattern, '', $script, limit: 1, count: $count);

        return $count === 1 && preg_match(self::MENTIONS_BIOME, (string) $rest) !== 1;
    }

    /**
     * The script with its only Biome command made conditional, or null when
     * that cannot be done safely.
     */
    private function rewrite(string $script): ?string
    {
        $segments = explode('&&', $script);
        $running = preg_grep(self::MENTIONS_BIOME, $segments) ?: [];

        if (count($running) !== 1) {
            return null;
        }

        $index = array_key_first($running);
        $arguments = $this->directArguments($running[$index]);

        if ($arguments === null) {
            return null;
        }

        $paths = (string) preg_replace('/\s+--(?:write|fix)(?=\s|$)/', '', $arguments);

        if (preg_match('/\s-/', $paths) === 1) {
            return null;
        }

        $segments[$index] = str_replace(trim($running[$index]), $this->conditional($paths), $running[$index]);

        return implode('&&', $segments);
    }

    private function problem(string $script): string
    {
        if (preg_match(self::MENTIONS_BIOME, $script) !== 1) {
            return 'does not run Biome directly';
        }

        foreach (explode('&&', $script) as $segment) {
            $arguments = $this->directArguments($segment);

            if ($arguments !== null) {
                return preg_match('/\s--(?:write|fix)(?=\s|$)/', $arguments) === 1
                    ? 'lets Biome fix files in CI too, where the fixes are discarded and the job passes'
                    : 'only reports Biome issues instead of fixing them locally';
            }
        }

        return 'does not run Biome in the standard form';
    }

    /**
     * What a script segment passes to `biome ci` or `biome check`, or null when
     * the segment is anything but that one command.
     */
    private function directArguments(string $segment): ?string
    {
        return preg_match('/^biome\s+(?:ci|check)'.self::ARGUMENTS.'$/', trim($segment), $matches) === 1
            ? $matches[1]
            : null;
    }

    /**
     * @param  string  $paths  Including the leading space, or empty.
     */
    private function conditional(string $paths): string
    {
        $check = $this->policy()->string('biome.ciLint.check');
        $fix = $this->policy()->string('biome.ciLint.fix');

        return "if [ \"\$CI\" = true ]; then {$check}{$paths}; else {$fix}{$paths}; fi";
    }

    /**
     * A policy command as a pattern that tolerates extra whitespace.
     */
    private function command(string $key): string
    {
        return str_replace(' ', '\s+', preg_quote($this->policy()->string($key), '/'));
    }
}
