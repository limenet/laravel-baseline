<?php

use Limenet\LaravelBaseline\Checks\Checks\RunsCiLintHookInClaudeSettingsCheck;
use Limenet\LaravelBaseline\Checks\Checks\RunsNpmCiLintHookInClaudeSettingsCheck;
use Limenet\LaravelBaseline\Enums\CheckResult;
use Limenet\LaravelBaseline\Project\Profile;

$npmGroup = [
    'matcher' => '',
    'hooks' => [['type' => 'command', 'command' => 'npm run ci-lint']],
];

$composerGroup = [
    'matcher' => '',
    'hooks' => [['type' => 'command', 'command' => 'ddev composer run ci-lint']],
];

$packageJson = json_encode(['scripts' => ['ci-lint' => 'biome ci']]);

it('runsNpmCiLintHookInClaudeSettings passes when the Stop hook is configured', function () use ($npmGroup, $composerGroup, $packageJson): void {
    bindFakeComposer([]);
    $this->withTempBasePath([
        'package.json' => $packageJson,
        '.claude/settings.json' => json_encode(['hooks' => ['Stop' => [$composerGroup, $npmGroup]]]),
    ]);

    [$check, $collector] = makeCheckWithCollector(RunsNpmCiLintHookInClaudeSettingsCheck::class);
    expect($check->check())->toBe(CheckResult::PASS);
    expect($collector->all())->toBeEmpty();
});

it('runsNpmCiLintHookInClaudeSettings fails when only the composer hook is configured', function () use ($composerGroup, $packageJson): void {
    bindFakeComposer([]);
    $this->withTempBasePath([
        'package.json' => $packageJson,
        '.claude/settings.json' => json_encode(['hooks' => ['Stop' => [$composerGroup]]]),
    ]);

    [$check, $collector] = makeCheckWithCollector(RunsNpmCiLintHookInClaudeSettingsCheck::class);
    expect($check->check())->toBe(CheckResult::FAIL);
    expect($collector->all())->toContain('Claude settings: add a Stop hook running "npm run ci-lint" to .claude/settings.json');
});

it('runsNpmCiLintHookInClaudeSettings requires nothing without a ci-lint npm script', function (array $files): void {
    bindFakeComposer([]);
    $this->withTempBasePath($files);

    [$check, $collector] = makeCheckWithCollector(RunsNpmCiLintHookInClaudeSettingsCheck::class);
    expect($check->check())->toBe(CheckResult::PASS);
    expect($check->fix())->toBe(CheckResult::PASS);
    expect($collector->all())->toBeEmpty();
    expect(file_exists(base_path('.claude/settings.json')))->toBeFalse();
})->with([
    'no package.json' => [[]],
    'no scripts' => [['package.json' => '{}']],
    'other scripts only' => [['package.json' => '{"scripts": {"build": "vite build"}}']],
    'blank script' => [['package.json' => '{"scripts": {"ci-lint": " "}}']],
]);

it('runsNpmCiLintHookInClaudeSettings fix creates the settings file when missing', function () use ($npmGroup, $packageJson): void {
    bindFakeComposer([]);
    $this->withTempBasePath(['package.json' => $packageJson]);

    $check = makeCheck(RunsNpmCiLintHookInClaudeSettingsCheck::class);
    expect($check->fix())->toBe(CheckResult::PASS);
    expect($check->fix())->toBe(CheckResult::PASS);

    $settings = json_decode(file_get_contents(base_path('.claude/settings.json')), true);
    expect($settings['hooks']['Stop'])->toBe([$npmGroup]);
});

it('runsNpmCiLintHookInClaudeSettings fix ends up next to the composer hook', function (Profile $profile) use ($npmGroup, $composerGroup, $packageJson): void {
    $project = makeProject($profile, [
        'composer.json' => '{}',
        'package.json' => $packageJson,
        '.claude/settings.json' => json_encode(['permissions' => ['allow' => ['Bash(ls:*)']]]),
    ]);

    expect(makeCheck(RunsCiLintHookInClaudeSettingsCheck::class, $project)->fix())->toBe(CheckResult::PASS);
    expect(makeCheck(RunsNpmCiLintHookInClaudeSettingsCheck::class, $project)->fix())->toBe(CheckResult::PASS);

    $settings = json_decode(file_get_contents($project->path('.claude/settings.json')), true);
    expect($settings)->toBe([
        'permissions' => ['allow' => ['Bash(ls:*)']],
        'hooks' => ['Stop' => [$composerGroup, $npmGroup]],
    ]);
})->with([Profile::Php, Profile::WordPress]);
