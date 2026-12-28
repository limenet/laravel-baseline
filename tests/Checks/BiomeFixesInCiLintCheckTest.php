<?php

use Limenet\LaravelBaseline\Checks\Checks\BiomeFixesInCiLintCheck;
use Limenet\LaravelBaseline\Enums\CheckResult;
use Limenet\LaravelBaseline\Project\Profile;

const BIOME_CONDITIONAL = 'if [ "$CI" = true ]; then biome ci; else biome check --write; fi';

function biomeCiLintPackage(string $script): string
{
    return json_encode([
        'scripts' => ['ci-lint' => $script],
        'devDependencies' => ['@biomejs/biome' => '^2.6.11'],
    ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
}

it('biomeFixesInCiLint stays silent in a project without Biome', function (array $files): void {
    $this->withTempBasePath($files);

    [$check, $collector] = makeCheckWithCollector(BiomeFixesInCiLintCheck::class);

    expect($check->check())->toBe(CheckResult::PASS);
    expect($collector->all())->toBe([]);
})->with([
    'no package.json' => [['composer.json' => '{}']],
    'no Biome' => [['package.json' => '{"scripts": {"ci-lint": "eslint ."}}']],
]);

it('biomeFixesInCiLint finds Biome in dependencies too', function (): void {
    $this->withTempBasePath(['package.json' => '{"dependencies": {"@biomejs/biome": "^2.6.11"}}']);

    expect(makeCheck(BiomeFixesInCiLintCheck::class)->check())->toBe(CheckResult::FAIL);
});

it('biomeFixesInCiLint judges the script', function (string $script, CheckResult $expected): void {
    $this->withTempBasePath(['package.json' => biomeCiLintPackage($script)]);

    expect(makeCheck(BiomeFixesInCiLintCheck::class)->check())->toBe($expected);
})->with([
    'standard' => [BIOME_CONDITIONAL, CheckResult::PASS],
    'quoted true and extra whitespace' => ['if [ "$CI" = "true" ] ; then  biome ci ;  else biome check --write ; fi', CheckResult::PASS],
    'mentions biome.json elsewhere' => ['test -f biome.json && '.BIOME_CONDITIONAL, CheckResult::PASS],
    'inverted condition' => ['if [ -z "$CI" ]; then biome ci; else biome check --write; fi', CheckResult::FAIL],
    'swapped branches' => ['if [ "$CI" = true ]; then biome check --write; else biome ci; fi', CheckResult::FAIL],
    'never fixes' => ['if [ "$CI" = true ]; then biome ci; else biome check; fi', CheckResult::FAIL],
    'second Biome run' => [BIOME_CONDITIONAL.' && biome check --write', CheckResult::FAIL],
]);

it('biomeFixesInCiLint explains what is wrong', function (string $script, string $problem): void {
    $this->withTempBasePath(['package.json' => biomeCiLintPackage($script)]);

    [$check, $collector] = makeCheckWithCollector(BiomeFixesInCiLintCheck::class);

    expect($check->check())->toBe(CheckResult::FAIL);
    expect($collector->all())->toHaveCount(1);
    expect($collector->all()[0])
        ->toContain('ci-lint script in package.json')
        ->toContain($problem)
        ->toContain(BIOME_CONDITIONAL);
})->with([
    ['biome ci', 'only reports'],
    ['biome check', 'only reports'],
    ['biome check --write', 'fix files in CI too'],
    ['npm run lint -- --write', 'does not run Biome directly'],
    ['npx biome ci', 'not run Biome in the standard form'],
]);

it('biomeFixesInCiLint only writes when fixing, and only once', function (): void {
    $before = biomeCiLintPackage('biome ci');
    $project = makeProject(Profile::Php, ['package.json' => $before]);
    $file = $project->path('package.json');
    $check = makeCheck(BiomeFixesInCiLintCheck::class, $project);

    expect($check->check())->toBe(CheckResult::FAIL);
    expect(file_get_contents($file))->toBe($before);

    expect($check->fix())->toBe(CheckResult::PASS);
    $after = file_get_contents($file);
    expect($after)->toBe(biomeCiLintPackage(BIOME_CONDITIONAL));

    expect($check->fix())->toBe(CheckResult::PASS);
    expect(file_get_contents($file))->toBe($after);
});

it('biomeFixesInCiLint leaves scripts alone it cannot rewrite safely', function (string $script): void {
    $before = biomeCiLintPackage($script);
    $project = makeProject(Profile::Php, ['package.json' => $before]);

    expect(makeCheck(BiomeFixesInCiLintCheck::class, $project)->fix())->toBe(CheckResult::FAIL);
    expect(file_get_contents($project->path('package.json')))->toBe($before);
})->with([
    'biome ci || true',
    'biome ci $(git ls-files)',
    'biome ci js && biome ci policy',
    'biome check --staged',
    'npx biome ci',
]);

it('biomeFixesInCiLint does not touch an invalid package.json', function (): void {
    $project = makeProject(Profile::Php, ['package.json' => '{"scripts": ']);

    [$check, $collector] = makeCheckWithCollector(BiomeFixesInCiLintCheck::class, $project);

    expect($check->fix())->toBe(CheckResult::FAIL);
    expect($collector->all())->toBe(['package.json is not valid JSON']);
    expect(file_get_contents($project->path('package.json')))->toBe('{"scripts": ');
});
