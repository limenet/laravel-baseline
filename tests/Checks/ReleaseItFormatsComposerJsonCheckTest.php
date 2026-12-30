<?php

use Limenet\LaravelBaseline\Checks\Checks\ReleaseItBumpsWordpressThemeVersionCheck;
use Limenet\LaravelBaseline\Checks\Checks\ReleaseItFormatsComposerJsonCheck;
use Limenet\LaravelBaseline\Enums\CheckResult;
use Limenet\LaravelBaseline\Policy\Policy;
use Limenet\LaravelBaseline\Project\Profile;
use Limenet\LaravelBaseline\Project\Project;

function releaseItBiomeProject(?array $releaseIt, array $files = []): Project
{
    return makeProject(Profile::Php, [
        'package.json' => json_encode(['devDependencies' => ['@biomejs/biome' => '^2.6.12']]),
        ...($releaseIt === null ? [] : ['.release-it.json' => json_encode($releaseIt)]),
        ...$files,
    ]);
}

it('releaseItFormatsComposerJson passes when an after:bump hook formats composer.json', function (array|string $hooks): void {
    $project = releaseItBiomeProject(['hooks' => ['after:bump' => $hooks]]);

    [$check, $collector] = makeCheckWithCollector(ReleaseItFormatsComposerJsonCheck::class, $project);

    expect($check->check())->toBe(CheckResult::PASS)
        ->and($collector->all())->toBe([]);
})->with([
    'policy command' => [[Policy::fromDirectory()->string('biome.composerJsonHook')]],
    'as a string' => ['biome format --write composer.json'],
    'in a list' => [['npm run build', 'npx biome check --write composer.json package.json']],
    '--fix after the path' => ['node_modules/.bin/biome check composer.json --fix'],
]);

it('releaseItFormatsComposerJson fails when no after:bump hook formats composer.json', function (array $releaseIt): void {
    [$check, $collector] = makeCheckWithCollector(ReleaseItFormatsComposerJsonCheck::class, releaseItBiomeProject($releaseIt));

    expect($check->check())->toBe(CheckResult::FAIL)
        ->and($collector->all())->toHaveCount(1)
        ->and($collector->all()[0])->toContain('.release-it.json')
        ->toContain(Policy::fromDirectory()->string('biome.composerJsonHook'));
})->with([
    'no hooks' => [['git' => ['commit' => true]]],
    'empty hooks' => [['hooks' => []]],
    'report only' => [['hooks' => ['after:bump' => 'npx biome check composer.json']]],
    'only mentions the file' => [['hooks' => ['after:bump' => 'git add composer.json']]],
    'other file' => [['hooks' => ['after:bump' => 'npx biome check --write package.json']]],
    'split over two hooks' => [['hooks' => ['after:bump' => ['npx biome check --write package.json', 'git add composer.json']]]],
    'too early' => [['hooks' => ['before:bump' => 'npx biome check --write composer.json']]],
]);

it('releaseItFormatsComposerJson adds the hook and keeps existing ones', function (): void {
    $project = releaseItBiomeProject([
        'git' => ['tagName' => 'v${version}'],
        'hooks' => ['after:bump' => 'npm run build', 'before:init' => 'npm test'],
    ]);

    expect(makeCheck(ReleaseItFormatsComposerJsonCheck::class, $project)->fix())->toBe(CheckResult::PASS);

    $config = json_decode((string) file_get_contents($project->path('.release-it.json')), true);

    expect($config)->toBe([
        'git' => ['tagName' => 'v${version}'],
        'hooks' => [
            'after:bump' => ['npm run build', Policy::fromDirectory()->string('biome.composerJsonHook')],
            'before:init' => 'npm test',
        ],
    ]);
});

it('releaseItFormatsComposerJson coexists with the theme version hook', function (): void {
    $themeHook = Policy::fromDirectory()->string('wordpress.themeVersionHook');
    $project = releaseItBiomeProject(
        ['hooks' => ['after:bump' => [$themeHook]]],
        ['style.css' => "/*\nTheme Name: Acme\nVersion: 1.0.0\n*/\n"],
    );

    expect(makeCheck(ReleaseItFormatsComposerJsonCheck::class, $project)->fix())->toBe(CheckResult::PASS)
        ->and(makeCheck(ReleaseItBumpsWordpressThemeVersionCheck::class, $project)->check())->toBe(CheckResult::PASS);

    $config = json_decode((string) file_get_contents($project->path('.release-it.json')), true);

    expect($config['hooks']['after:bump'])->toBe([$themeHook, Policy::fromDirectory()->string('biome.composerJsonHook')]);
});

it('releaseItFormatsComposerJson passes silently without Biome', function (array $files): void {
    [$check, $collector] = makeCheckWithCollector(
        ReleaseItFormatsComposerJsonCheck::class,
        makeProject(Profile::Php, ['.release-it.json' => '{}', ...$files]),
    );

    expect($check->check())->toBe(CheckResult::PASS)
        ->and($collector->all())->toBe([]);
})->with([
    'no package.json' => [[]],
    'Biome not installed' => [['package.json' => '{"devDependencies": {"release-it": "^21.3.0"}}']],
]);

it('releaseItFormatsComposerJson finds Biome in dependencies too', function (): void {
    $project = releaseItBiomeProject([], ['package.json' => '{"dependencies": {"@biomejs/biome": "^2.6.12"}}']);

    expect(makeCheck(ReleaseItFormatsComposerJsonCheck::class, $project)->check())->toBe(CheckResult::FAIL);
});

it('releaseItFormatsComposerJson warns before release-it is set up', function (): void {
    $project = releaseItBiomeProject(null);

    expect(makeCheck(ReleaseItFormatsComposerJsonCheck::class, $project)->fix())->toBe(CheckResult::WARN)
        ->and(file_exists($project->path('.release-it.json')))->toBeFalse();
});

it('releaseItFormatsComposerJson applies to every profile', function (): void {
    expect(ReleaseItFormatsComposerJsonCheck::profiles())->toBe(Profile::cases());
});
