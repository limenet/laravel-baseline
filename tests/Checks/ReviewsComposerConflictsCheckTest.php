<?php

use Limenet\LaravelBaseline\Checks\Checks\ReviewsComposerConflictsCheck;
use Limenet\LaravelBaseline\Enums\CheckResult;
use Limenet\LaravelBaseline\Project\Profile;

/**
 * @param  array<string,string>  $conflict
 * @return array<string,string>
 */
function conflictReviewFiles(array $conflict, string $type = 'project'): array
{
    return [
        'composer.json' => (string) json_encode(['type' => $type, 'conflict' => $conflict]),
        'composer.lock' => (string) json_encode(['packages' => [['name' => 'acme/widget', 'version' => '7.2.0']]]),
    ];
}

it('reviewsComposerConflicts applies only while a conflict is unresolved', function (array $conflict, bool $expected): void {
    $this->withTempBasePath(conflictReviewFiles($conflict));

    expect(makeCheck(ReviewsComposerConflictsCheck::class)->isApplicable())->toBe($expected);
})->with([
    'no conflicts' => [[], false],
    'cap' => [['acme/widget' => '>=8.0'], true],
    'provably obsolete' => [['acme/widget' => '7.1.0'], false],
    'floor' => [['acme/widget' => '<7.0'], false],
]);

it('reviewsComposerConflicts does not apply without a composer.json', function (): void {
    expect(makeCheck(ReviewsComposerConflictsCheck::class, makeProject(Profile::Php))->isApplicable())->toBeFalse();
});

it('reviewsComposerConflicts does not apply to a library', function (): void {
    $project = makeProject(Profile::Php, conflictReviewFiles(['acme/widget' => '>=8.0'], 'library'));

    expect(makeCheck(ReviewsComposerConflictsCheck::class, $project)->isApplicable())->toBeFalse();
});

it('reviewsComposerConflicts expires after 14 days', function (int $daysAgo, CheckResult $expected): void {
    $lastRun = now()->subDays($daysAgo)->toAtomString();
    $this->withTempBasePath([
        ...conflictReviewFiles(['acme/widget' => '>=8.0']),
        'config/baseline.php' => "<?php\n\nreturn ['periodic' => ['reviewsComposerConflicts' => '{$lastRun}']];\n",
    ]);

    expect(makeCheck(ReviewsComposerConflictsCheck::class)->check())->toBe($expected);
})->with([
    'recent' => [13, CheckResult::PASS],
    'expired' => [15, CheckResult::FAIL],
]);

it('reviewsComposerConflicts lists the entries to review', function (): void {
    $this->withTempBasePath(conflictReviewFiles(['acme/widget' => '>=8.0', 'acme/gone' => '1.2.3', 'acme/floor' => '<2.0']));

    expect(makeCheck(ReviewsComposerConflictsCheck::class)->promptDescription())
        ->toContain('acme/widget: >=8.0 (installed: 7.2.0)')
        ->toContain('acme/gone: 1.2.3 (not in composer.lock)')
        ->not->toContain('acme/floor');
});
