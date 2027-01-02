<?php

use Limenet\LaravelBaseline\Checks\Checks\RelaxesZshOptionsInClaudeSettingsCheck;
use Limenet\LaravelBaseline\Checks\FixableInterface;
use Limenet\LaravelBaseline\Enums\CheckResult;
use Limenet\LaravelBaseline\Project\Profile;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

$command = <<<'SH'
echo '[ -z "$ZSH_VERSION" ] || setopt nonomatch shwordsplit' >> "$CLAUDE_ENV_FILE"
SH;

$expectedGroup = [
    'matcher' => '',
    'hooks' => [['type' => 'command', 'command' => $command]],
];

/**
 * Runs the hook the way Claude Code does, then $script in $shell behind the
 * lines the hook left in CLAUDE_ENV_FILE.
 */
$runBehindHook = function (string $shell, string $script) use ($command): Process {
    $envFile = tempnam(sys_get_temp_dir(), 'baseline-env-');

    try {
        (new Process(['sh', '-c', $command], env: ['CLAUDE_ENV_FILE' => $envFile]))->mustRun();

        $process = new Process([$shell, '-c', file_get_contents($envFile).$script]);
        $process->run();

        return $process;
    } finally {
        unlink($envFile);
    }
};

it('relaxesZshOptionsInClaudeSettings implements FixableInterface', function (): void {
    expect(makeCheck(RelaxesZshOptionsInClaudeSettingsCheck::class))->toBeInstanceOf(FixableInterface::class);
});

it('relaxesZshOptionsInClaudeSettings passes when the hook is configured', function () use ($expectedGroup): void {
    bindFakeComposer([]);
    $this->withTempBasePath([
        '.claude/settings.json' => json_encode(['hooks' => ['SessionStart' => [$expectedGroup]]]),
    ]);

    expect(makeCheck(RelaxesZshOptionsInClaudeSettingsCheck::class)->check())->toBe(CheckResult::PASS);
});

it('relaxesZshOptionsInClaudeSettings fails when the settings file is missing', function () use ($command): void {
    bindFakeComposer([]);
    $this->withTempBasePath([]);

    [$check, $collector] = makeCheckWithCollector(RelaxesZshOptionsInClaudeSettingsCheck::class);
    expect($check->check())->toBe(CheckResult::FAIL);
    expect($collector->all())->toContain('Claude settings: add a SessionStart hook running "'.$command.'" to .claude/settings.json');
});

it('relaxesZshOptionsInClaudeSettings fails when the hook sits on another event', function () use ($expectedGroup): void {
    bindFakeComposer([]);
    $this->withTempBasePath([
        '.claude/settings.json' => json_encode(['hooks' => ['Stop' => [$expectedGroup]]]),
    ]);

    expect(makeCheck(RelaxesZshOptionsInClaudeSettingsCheck::class)->check())->toBe(CheckResult::FAIL);
});

it('relaxesZshOptionsInClaudeSettings fix keeps existing hooks and is idempotent', function () use ($expectedGroup): void {
    bindFakeComposer([]);
    $other = ['matcher' => 'startup', 'hooks' => [['type' => 'command', 'command' => 'echo hello']]];
    $stop = ['matcher' => '', 'hooks' => [['type' => 'command', 'command' => 'ddev composer run ci-lint']]];
    $this->withTempBasePath([
        '.claude/settings.json' => json_encode(['hooks' => ['SessionStart' => [$other], 'Stop' => [$stop]]]),
    ]);

    $check = makeCheck(RelaxesZshOptionsInClaudeSettingsCheck::class);
    expect($check->fix())->toBe(CheckResult::PASS);

    $written = file_get_contents(base_path('.claude/settings.json'));
    expect(json_decode($written, true)['hooks'])->toBe([
        'SessionStart' => [$other, $expectedGroup],
        'Stop' => [$stop],
    ]);

    expect($check->fix())->toBe(CheckResult::PASS);
    expect(file_get_contents(base_path('.claude/settings.json')))->toBe($written);
});

it('relaxesZshOptionsInClaudeSettings fixes a standalone project', function (Profile $profile) use ($expectedGroup): void {
    $project = makeProject($profile, ['composer.json' => '{}']);

    $check = makeCheck(RelaxesZshOptionsInClaudeSettingsCheck::class, $project);
    expect($check->check())->toBe(CheckResult::FAIL);
    expect($check->fix())->toBe(CheckResult::PASS);

    $settings = json_decode(file_get_contents($project->path('.claude/settings.json')), true);
    expect($settings['hooks']['SessionStart'])->toBe([$expectedGroup]);
})->with([Profile::Php, Profile::WordPress]);

it('writes a hook line that bash ignores without failing', function () use ($runBehindHook): void {
    $process = $runBehindHook('bash', 'echo "status $?"');

    expect($process->getOutput())->toBe("status 0\n");
    expect($process->getErrorOutput())->toBe('');
})->skip(fn (): bool => (new ExecutableFinder)->find('bash') === null, 'bash is not installed');

it('writes a hook line that makes zsh treat globs and variables like bash', function () use ($runBehindHook): void {
    $process = $runBehindHook('zsh', 'echo --include=*.nope; C="echo a b"; $C');

    expect($process->getOutput())->toBe("--include=*.nope\na b\n");
    expect($process->getErrorOutput())->toBe('');
})->skip(fn (): bool => (new ExecutableFinder)->find('zsh') === null, 'zsh is not installed');
