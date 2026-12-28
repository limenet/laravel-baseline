<?php

use Limenet\LaravelBaseline\Checks\Checks\UsesLaravelBoostCheck;
use Limenet\LaravelBaseline\Enums\CheckResult;

it('usesLaravelBoost fails when not installed', function (): void {
    bindFakeComposer(['laravel/boost' => false]);
    $this->withTempBasePath(['composer.json' => json_encode(['name' => 'tmp'])]);

    expect(makeCheck(UsesLaravelBoostCheck::class)->check())->toBe(CheckResult::FAIL);
});

it('usesLaravelBoost fails when boost:update post-update script is missing', function (): void {
    bindFakeComposer(['laravel/boost' => true]);
    $composer = [
        'require' => ['laravel/boost' => '^2.0'],
        'scripts' => ['post-update-cmd' => ['php artisan other:command']],
    ];
    $this->withTempBasePath(['composer.json' => json_encode($composer)]);

    expect(makeCheck(UsesLaravelBoostCheck::class)->check())->toBe(CheckResult::FAIL);
});

it('usesLaravelBoost fails when boost.json is missing', function (): void {
    bindFakeComposer(['laravel/boost' => true]);
    $composer = [
        'require' => ['laravel/boost' => '^2.0'],
        'scripts' => ['post-update-cmd' => ['php artisan boost:update']],
    ];
    $this->withTempBasePath(['composer.json' => json_encode($composer)]);

    [$check, $collector] = makeCheckWithCollector(UsesLaravelBoostCheck::class);
    expect($check->check())->toBe(CheckResult::FAIL);
    expect($collector->all())->toContain('Laravel Boost configuration missing: Create boost.json in project root');
});

// === V2 Tests ===

it('usesLaravelBoost v2 passes with correct configuration', function (): void {
    bindFakeComposer(['laravel/boost' => true]);
    $composer = [
        'require' => ['laravel/boost' => '^2.0'],
        'scripts' => ['post-update-cmd' => ['php artisan boost:update']],
    ];
    $boostConfig = [
        'agents' => ['claude_code'],
        'guidelines' => true,
        'mcp' => true,
        'packages' => ['limenet/laravel-baseline'],
        'skills' => ['updating-dependencies'],
    ];
    $this->withTempBasePath([
        'composer.json' => json_encode($composer),
        'boost.json' => json_encode($boostConfig),
    ]);

    expect(makeCheck(UsesLaravelBoostCheck::class)->check())->toBe(CheckResult::PASS);
});

it('usesLaravelBoost v2 passes with extra keys and agents', function (): void {
    bindFakeComposer(['laravel/boost' => true]);
    $composer = [
        'require' => ['laravel/boost' => '^2.0'],
        'scripts' => ['post-update-cmd' => ['php artisan boost:update']],
    ];
    $boostConfig = [
        'agents' => ['claude_code', 'cursor'],
        'guidelines' => true,
        'mcp' => true,
        'extra_key' => 'extra_value',
        'packages' => ['limenet/laravel-baseline'],
        'skills' => ['updating-dependencies'],
    ];
    $this->withTempBasePath([
        'composer.json' => json_encode($composer),
        'boost.json' => json_encode($boostConfig),
    ]);

    expect(makeCheck(UsesLaravelBoostCheck::class)->check())->toBe(CheckResult::PASS);
});

it('usesLaravelBoost v2 fails when agents are missing', function (): void {
    bindFakeComposer(['laravel/boost' => true]);
    $composer = [
        'require' => ['laravel/boost' => '^2.0'],
        'scripts' => ['post-update-cmd' => ['php artisan boost:update']],
    ];
    $boostConfig = [
        'agents' => [],  // missing claude_code
        'guidelines' => true,
        'mcp' => true,
        'packages' => ['limenet/laravel-baseline'],
        'skills' => ['updating-dependencies'],
    ];
    $this->withTempBasePath([
        'composer.json' => json_encode($composer),
        'boost.json' => json_encode($boostConfig),
    ]);

    [$check, $collector] = makeCheckWithCollector(UsesLaravelBoostCheck::class);
    expect($check->check())->toBe(CheckResult::FAIL);
    expect($collector->all())->toContain('Laravel Boost v2 configuration incomplete: boost.json must include agents: claude_code');
});

it('usesLaravelBoost v2 fails when disallowed agents are present', function (): void {
    bindFakeComposer(['laravel/boost' => true]);
    $composer = [
        'require' => ['laravel/boost' => '^2.0'],
        'scripts' => ['post-update-cmd' => ['php artisan boost:update']],
    ];
    $boostConfig = [
        'agents' => ['claude_code', 'copilot', 'junie'],
        'guidelines' => true,
        'mcp' => true,
        'packages' => ['limenet/laravel-baseline'],
        'skills' => ['updating-dependencies'],
    ];
    $this->withTempBasePath([
        'composer.json' => json_encode($composer),
        'boost.json' => json_encode($boostConfig),
    ]);

    [$check, $collector] = makeCheckWithCollector(UsesLaravelBoostCheck::class);
    expect($check->check())->toBe(CheckResult::FAIL);
    expect($collector->all())->toContain('Laravel Boost v2 configuration incomplete: boost.json must not include agents: copilot, junie');
});

it('usesLaravelBoost fix removes disallowed agents', function (): void {
    bindFakeComposer(['laravel/boost' => true]);
    $composer = [
        'require' => ['laravel/boost' => '^2.0'],
        'scripts' => ['post-update-cmd' => ['php artisan boost:update']],
    ];
    $boostConfig = [
        'agents' => ['claude_code', 'copilot', 'junie'],
        'guidelines' => true,
        'mcp' => true,
        'packages' => ['limenet/laravel-baseline'],
        'skills' => ['updating-dependencies'],
    ];
    $this->withTempBasePath([
        'composer.json' => json_encode($composer),
        'boost.json' => json_encode($boostConfig),
    ]);

    makeCheck(UsesLaravelBoostCheck::class)->fix();

    $updated = json_decode(file_get_contents(base_path('boost.json')), true);
    expect($updated['agents'])->toBe(['claude_code']);
});

it('usesLaravelBoost v2 fails when guidelines is not true', function (): void {
    bindFakeComposer(['laravel/boost' => true]);
    $composer = [
        'require' => ['laravel/boost' => '^2.0'],
        'scripts' => ['post-update-cmd' => ['php artisan boost:update']],
    ];
    $boostConfig = [
        'agents' => ['claude_code'],
        'guidelines' => false,
        'mcp' => true,
        'packages' => ['limenet/laravel-baseline'],
        'skills' => ['updating-dependencies'],
    ];
    $this->withTempBasePath([
        'composer.json' => json_encode($composer),
        'boost.json' => json_encode($boostConfig),
    ]);

    [$check, $collector] = makeCheckWithCollector(UsesLaravelBoostCheck::class);
    expect($check->check())->toBe(CheckResult::FAIL);
    expect($collector->all())->toContain('Laravel Boost v2 configuration incomplete: boost.json must set "guidelines": true');
});

it('usesLaravelBoost v2 fails when guidelines is missing', function (): void {
    bindFakeComposer(['laravel/boost' => true]);
    $composer = [
        'require' => ['laravel/boost' => '^2.0'],
        'scripts' => ['post-update-cmd' => ['php artisan boost:update']],
    ];
    $boostConfig = [
        'agents' => ['claude_code'],
        'mcp' => true,
        'packages' => ['limenet/laravel-baseline'],
        'skills' => ['updating-dependencies'],
    ];
    $this->withTempBasePath([
        'composer.json' => json_encode($composer),
        'boost.json' => json_encode($boostConfig),
    ]);

    [$check, $collector] = makeCheckWithCollector(UsesLaravelBoostCheck::class);
    expect($check->check())->toBe(CheckResult::FAIL);
    expect($collector->all())->toContain('Laravel Boost v2 configuration incomplete: boost.json must set "guidelines": true');
});

it('usesLaravelBoost v2 fails when mcp is not true', function (): void {
    bindFakeComposer(['laravel/boost' => true]);
    $composer = [
        'require' => ['laravel/boost' => '^2.0'],
        'scripts' => ['post-update-cmd' => ['php artisan boost:update']],
    ];
    $boostConfig = [
        'agents' => ['claude_code'],
        'guidelines' => true,
        'mcp' => false,
        'packages' => ['limenet/laravel-baseline'],
        'skills' => ['updating-dependencies'],
    ];
    $this->withTempBasePath([
        'composer.json' => json_encode($composer),
        'boost.json' => json_encode($boostConfig),
    ]);

    [$check, $collector] = makeCheckWithCollector(UsesLaravelBoostCheck::class);
    expect($check->check())->toBe(CheckResult::FAIL);
    expect($collector->all())->toContain('Laravel Boost v2 configuration incomplete: boost.json must set "mcp": true');
});

it('usesLaravelBoost v2 fails when mcp is missing', function (): void {
    bindFakeComposer(['laravel/boost' => true]);
    $composer = [
        'require' => ['laravel/boost' => '^2.0'],
        'scripts' => ['post-update-cmd' => ['php artisan boost:update']],
    ];
    $boostConfig = [
        'agents' => ['claude_code'],
        'guidelines' => true,
        'packages' => ['limenet/laravel-baseline'],
        'skills' => ['updating-dependencies'],
    ];
    $this->withTempBasePath([
        'composer.json' => json_encode($composer),
        'boost.json' => json_encode($boostConfig),
    ]);

    [$check, $collector] = makeCheckWithCollector(UsesLaravelBoostCheck::class);
    expect($check->check())->toBe(CheckResult::FAIL);
    expect($collector->all())->toContain('Laravel Boost v2 configuration incomplete: boost.json must set "mcp": true');
});

it('usesLaravelBoost v2 detected from require-dev', function (): void {
    bindFakeComposer(['laravel/boost' => true]);
    $composer = [
        'require-dev' => ['laravel/boost' => '^2.0'],
        'scripts' => ['post-update-cmd' => ['php artisan boost:update']],
    ];
    $boostConfig = [
        'agents' => ['claude_code'],
        'guidelines' => true,
        'mcp' => true,
        'packages' => ['limenet/laravel-baseline'],
        'skills' => ['updating-dependencies'],
    ];
    $this->withTempBasePath([
        'composer.json' => json_encode($composer),
        'boost.json' => json_encode($boostConfig),
    ]);

    expect(makeCheck(UsesLaravelBoostCheck::class)->check())->toBe(CheckResult::PASS);
});

it('usesLaravelBoost passes with various v2 version constraints', function (string $constraint): void {
    bindFakeComposer(['laravel/boost' => true]);
    $composer = [
        'require' => ['laravel/boost' => $constraint],
        'scripts' => ['post-update-cmd' => ['php artisan boost:update']],
    ];
    $boostConfig = [
        'agents' => ['claude_code'],
        'guidelines' => true,
        'mcp' => true,
        'packages' => ['limenet/laravel-baseline'],
        'skills' => ['updating-dependencies'],
    ];
    $this->withTempBasePath([
        'composer.json' => json_encode($composer),
        'boost.json' => json_encode($boostConfig),
    ]);

    expect(makeCheck(UsesLaravelBoostCheck::class)->check())->toBe(CheckResult::PASS);
})->with([
    '^2.0',
    '^2.1',
    '^2.1.1',
    '~2.3',
    '>=2.0',
    '2.*',
]);

it('usesLaravelBoost fails when boost.json leaves the skills out', function (array $override, string $comment): void {
    bindFakeComposer(['laravel/boost' => true]);
    $this->withTempBasePath([
        'composer.json' => json_encode(['scripts' => ['post-update-cmd' => ['php artisan boost:update']]]),
        'boost.json' => json_encode([
            'agents' => ['claude_code'],
            'guidelines' => true,
            'mcp' => true,
            'packages' => ['limenet/laravel-baseline'],
            'skills' => ['updating-dependencies'],
            ...$override,
        ]),
    ]);

    [$check, $collector] = makeCheckWithCollector(UsesLaravelBoostCheck::class);
    expect($check->check())->toBe(CheckResult::FAIL)
        ->and($collector->all())->toContain($comment);
})->with([
    'no skills' => [
        ['skills' => []],
        'Laravel Boost v2 configuration incomplete: boost.json has no "skills", so boost:update installs none: Run "php artisan boost:install --skills"',
    ],
    'baseline not selected' => [
        ['packages' => ['spatie/laravel-backup']],
        'Laravel Boost v2 configuration incomplete: boost.json must include packages: limenet/laravel-baseline',
    ],
]);

it('usesLaravelBoost fix creates a boost.json with skills enabled', function (): void {
    bindFakeComposer(['laravel/boost' => true]);
    $this->withTempBasePath([
        'composer.json' => json_encode(['scripts' => ['post-update-cmd' => ['php artisan boost:update']]]),
    ]);

    expect(makeCheck(UsesLaravelBoostCheck::class)->fix())->toBe(CheckResult::PASS)
        ->and(json_decode(file_get_contents(base_path('boost.json')), true))->toBe([
            'agents' => ['claude_code'],
            'guidelines' => true,
            'mcp' => true,
            'skills' => ['updating-dependencies'],
            'cloud' => false,
            'packages' => ['limenet/laravel-baseline'],
        ]);
});

it('usesLaravelBoost fix keeps the existing skills, packages and cloud choice', function (): void {
    bindFakeComposer(['laravel/boost' => true]);
    $this->withTempBasePath([
        'composer.json' => json_encode(['scripts' => ['post-update-cmd' => ['php artisan boost:update']]]),
        'boost.json' => json_encode([
            'agents' => ['claude_code'],
            'cloud' => true,
            'guidelines' => true,
            'mcp' => true,
            'packages' => ['spatie/laravel-backup'],
            'skills' => ['laravel-backup'],
        ]),
    ]);

    expect(makeCheck(UsesLaravelBoostCheck::class)->fix())->toBe(CheckResult::PASS);

    $updated = json_decode(file_get_contents(base_path('boost.json')), true);
    expect($updated['packages'])->toBe(['spatie/laravel-backup', 'limenet/laravel-baseline'])
        ->and($updated['skills'])->toBe(['laravel-backup'])
        ->and($updated['cloud'])->toBeTrue();
});
