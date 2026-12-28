<?php

use Limenet\LaravelBaseline\Checks\Checks\ReviewsNpmOverridesCheck;
use Limenet\LaravelBaseline\Enums\CheckResult;
use Limenet\LaravelBaseline\Project\Profile;

/**
 * @param  array<string,mixed>  $overrides
 * @return array<string,string>
 */
function overrideReviewFiles(array $overrides): array
{
    return [
        'package.json' => (string) json_encode(['overrides' => $overrides]),
        'package-lock.json' => (string) json_encode(['packages' => [
            '' => new stdClass,
            'node_modules/vite' => ['version' => '7.0.0', 'dependencies' => ['rollup' => '^4.43.0']],
            'node_modules/rollup' => ['version' => '4.63.6'],
        ]]),
    ];
}

it('reviewsNpmOverrides applies only while an override is unresolved', function (array $overrides, bool $expected): void {
    $project = makeProject(Profile::WordPress, overrideReviewFiles($overrides));

    expect(makeCheck(ReviewsNpmOverridesCheck::class, $project)->isApplicable())->toBe($expected);
})->with([
    'no overrides' => [[], false],
    'provably obsolete' => [['rollup' => '^4.50.0'], false],
    'pin' => [['rollup' => '4.63.6'], true],
]);

it('reviewsNpmOverrides does not apply without a package.json', function (): void {
    expect(makeCheck(ReviewsNpmOverridesCheck::class, makeProject(Profile::Php))->isApplicable())->toBeFalse();
});

it('reviewsNpmOverrides expires after 14 days', function (int $daysAgo, CheckResult $expected): void {
    $lastRun = now()->subDays($daysAgo)->toAtomString();
    $this->withTempBasePath([
        ...overrideReviewFiles(['rollup' => '4.63.6']),
        'config/baseline.php' => "<?php\n\nreturn ['periodic' => ['reviewsNpmOverrides' => '{$lastRun}']];\n",
    ]);

    expect(makeCheck(ReviewsNpmOverridesCheck::class)->check())->toBe($expected);
})->with([
    'recent' => [13, CheckResult::PASS],
    'expired' => [15, CheckResult::FAIL],
]);

it('reviewsNpmOverrides lists the entries to review', function (): void {
    $this->withTempBasePath(overrideReviewFiles(['rollup' => '4.63.6', 'gone' => 'npm:fork@1.0.0']));

    expect(makeCheck(ReviewsNpmOverridesCheck::class)->promptDescription())
        ->toContain('  - rollup: 4.63.6 (installed: 4.63.6; wanted by: vite ^4.43.0)')
        ->toContain('  - gone: npm:fork@1.0.0 (not in package-lock.json)');
});
