<?php

namespace Limenet\LaravelBaseline\Checks;

use Limenet\LaravelBaseline\Enums\CheckResult;
use Limenet\LaravelBaseline\Support\JsonFile;

abstract class AbstractClaudeSettingsCheck extends AbstractFixableCheck
{
    protected function claudeSettingsFile(): string
    {
        return $this->path('.claude/settings.json');
    }

    /**
     * Read and decode .claude/settings.json. Returns null when the file is
     * missing or empty (callers decide whether that is a failure).
     *
     * @return array<string,mixed>|null
     */
    protected function readClaudeSettings(): ?array
    {
        $file = $this->claudeSettingsFile();

        if (!file_exists($file)) {
            return null;
        }

        $content = file_get_contents($file);

        if ($content === false || trim($content) === '') {
            return null;
        }

        return json_decode($content, true, flags: JSON_THROW_ON_ERROR) ?? [];
    }

    /**
     * Distinguish the three states callers may need to message differently:
     * 'missing' (no file), 'empty' (file present but blank), or 'present'.
     */
    protected function claudeSettingsState(): string
    {
        $file = $this->claudeSettingsFile();

        if (!file_exists($file)) {
            return 'missing';
        }

        $content = file_get_contents($file);

        if ($content === false || trim($content) === '') {
            return 'empty';
        }

        return 'present';
    }

    /**
     * @param  array<string,mixed>  $settings
     */
    protected function writeClaudeSettings(array $settings): void
    {
        if (!is_dir($this->path('.claude'))) {
            mkdir($this->path('.claude'), 0755, true);
        }

        JsonFile::write($this->claudeSettingsFile(), $settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    protected function requireStopHook(string $command, bool $dry): CheckResult
    {
        return $this->requireHook('Stop', $command, $dry);
    }

    /**
     * Require a hook on $event running exactly $command, appending it as its own
     * group so that existing hooks stay untouched.
     */
    protected function requireHook(string $event, string $command, bool $dry): CheckResult
    {
        $settings = $this->readClaudeSettings() ?? [];

        /** @var list<array<string,mixed>> $groups */
        $groups = $settings['hooks'][$event] ?? [];

        foreach ($groups as $group) {
            foreach ($group['hooks'] ?? [] as $hook) {
                if (($hook['command'] ?? null) === $command) {
                    return CheckResult::PASS;
                }
            }
        }

        $this->addComment('Claude settings: add a '.$event.' hook running "'.$command.'" to .claude/settings.json');

        if ($dry) {
            return CheckResult::FAIL;
        }

        $groups[] = [
            'matcher' => '',
            'hooks' => [
                ['type' => 'command', 'command' => $command],
            ],
        ];
        $settings['hooks'][$event] = array_values($groups);

        $this->writeClaudeSettings($settings);

        return CheckResult::PASS;
    }

    /**
     * Append any required values that are not already present, preserving
     * existing entries and order.
     *
     * @param  list<string>  $existing
     * @param  list<string>  $required
     * @return list<string>
     */
    protected function mergeMissing(array $existing, array $required): array
    {
        foreach ($required as $value) {
            if (!in_array($value, $existing, true)) {
                $existing[] = $value;
            }
        }

        return array_values($existing);
    }
}
