# Development Guidelines

**Note:** Keep this file up-to-date as patterns evolve. If you add new helper methods, configuration parsers, or change the workflow, update the relevant sections in this document.

## Architecture Overview

This repository ships **two runners** from one policy:

- `limenet/laravel-baseline` (Composer, `src/`) — the PHP runner, entered two ways:
  - `php artisan limenet:laravel-baseline:check` — every check, for Laravel projects (the `laravel`
    profile);
  - `vendor/bin/baseline check` — the standalone CLI for other composer projects, which detects the
    `php` or `wordpress` profile and refuses Laravel apps.
- `@limenet-ch/baseline` (npm, `js/`) — the portable subset, for JS/TS projects with no PHP and no
  DDEV.

They do **not** share code, and deliberately so: PHP cannot reach into a JS project, and this
baseline's own guideline (`resources/boost/guidelines/core.blade.php`) puts `npm` on the host while
artisan runs inside DDEV, so shelling out across that boundary is not an option. What is shared is
the *policy* (`policy/`) and the *behavioural contract* (`fixtures/`), both read by both runners.
Drift is caught by the fixtures, not prevented by a common implementation.

Inside the PHP runner, every check declares the **profiles** it applies to (`profiles()`, default
`[Profile::Laravel]`) and reaches the project only through a `Project`: `LaravelProject` resolves
everything through the application at call time, `FilesystemProject` needs nothing but a root
directory. Anything the standalone CLI can load must stay free of Laravel — no `base_path()`, `str()`,
`config()`, facades or `Illuminate\*` — because a WordPress theme has none of it installed;
`tests/StandaloneFrameworkFreeTest.php` walks everything reachable and enforces that, and the
`standalone-smoke` workflow installs the package into a theme without Laravel and runs it.

The codebase uses a **one class per check** architecture:

```
src/
├── Checks/
│   ├── CheckInterface.php           # Contract for all checks
│   ├── AbstractCheck.php            # Base class with helper methods
│   ├── PeriodicCheckInterface.php   # Contract for periodic checks
│   ├── AbstractPeriodicCheck.php    # Base class for periodic checks
│   ├── CheckRegistry.php            # Registry of all check classes
│   ├── CommentCollector.php         # Manages comments for a check run
│   └── Checks/                      # Individual check classes
│       ├── BumpsComposerCheck.php
│       └── ...
├── Commands/                        # artisan: thin wrappers around Runner/
│   ├── CheckCommand.php             # CI-safe check runner
│   └── PeriodicCheckCommand.php     # Interactive periodic check runner
├── Cli/                             # vendor/bin/baseline (standalone, symfony/console)
│   ├── Application.php
│   └── Command/                     # check, periodic, install-skills
├── Runner/
│   ├── CheckRunner.php              # One run over a Project, shared by artisan and the CLI
│   └── PeriodicRunner.php
├── Project/
│   ├── Profile.php                  # laravel | php | wordpress
│   ├── Project.php                  # path(), hasComposerPackage(), policy(), state()
│   ├── LaravelProject.php           # base_path()/app() at call time
│   ├── FilesystemProject.php        # a root directory; .baseline.json state
│   └── ProfileDetector.php          # Standalone profile detection, Laravel refusal
├── Policy/
│   └── Policy.php                  # Typed reader for policy/policy.json
├── Skills/
│   └── SkillInstaller.php          # Copies resources/standalone/skills into .claude/skills
├── State/
│   ├── StateStore.php              # excludes + periodic last-run times
│   ├── PhpConfigStateStore.php     # config/baseline.php (Laravel)
│   └── JsonStateStore.php          # .baseline.json (standalone, same shape as npm)
└── Support/                        # Framework-free helpers (CheckName, Jsonc, PhpSourceFiles, WordPressHeader, …)

bin/baseline                        # The standalone CLI entry point

resources/
├── boost/                          # Laravel Boost resources shipped to Laravel consumers
│   ├── guidelines/core.blade.php   # Always-on AI guideline (dev loop, conventions)
│   └── skills/<name>/SKILL.md      # On-demand AI skills (e.g. creating-a-release)
└── standalone/skills/<name>/SKILL.md  # Non-Laravel variants, copied by `vendor/bin/baseline install-skills`

policy/                             # SHARED — read at runtime by both runners
├── policy.json                     # Floors, required keys, allow/deny lists
├── policy.schema.json
└── templates/editorconfig          # Canonical file bodies, verbatim

fixtures/                           # SHARED — executed by both test suites
└── <check-name>/<case>/
    ├── case.json                   # engines, PHP profiles (default laravel), verdict, fix outcome
    └── project/                    # materialised into a temp project root

js/                                 # The npm runner (@limenet-ch/baseline)
├── src/checks/                     # One class per check, mirroring src/Checks/Checks/
├── src/commands/                   # check, periodic, install-skills
├── skills/<name>/SKILL.md          # JS variants, copied by `baseline install-skills`
└── tests/                          # vitest, incl. the shared-fixture runner
```

`js/src` and `js/dist` sit at the same depth on purpose, so `../../policy` resolves identically in
source and in build output. Do not flatten that.

## Consumers Update Every 10–45 Days

Assume a consumer project updates its dependencies every 10–45 days, and updates this package in
the same run. Two consequences:

- A consumer skips releases. It may arrive at the current baseline from one several versions old,
  with its other dependencies jumping just as far at once, so a check cannot rely on an intermediate
  release having run its fix first.
- When an upstream tool changes shape (Rector bundling `driftingly/rector-laravel` from 2.9.5 is
  the example in `usesRector`), consumers sit in the old state for weeks. A check has to recognise
  both the old and the new state, and its fix has to move a project to the new one — never back to
  the old one. A project that pins the old state on purpose (`usesRector` accepts `rector/rector`
  capped below 2.9.5) is left alone.

## Check Size Guidelines

Keep each check **focused on a single concern**. When designing a check, distinguish between:

- **Setup** — installing the package, configuring schedules, adding required config files. These belong together since they're all needed before the feature works.
- **Customization / individual requirements** — specific sub-settings or registered entries that can independently be missing and independently disabled. Split these into their own checks.

A check with 3+ distinct conditions is a signal to review: ask whether any of those conditions are independently disableable or belong to a different concern. Good heuristics:
- If skipping one sub-check but not another makes sense for a project → split them.
- If all sub-checks are required together for the setup to function at all → keep them together.

**Example:** `UsesSpatieHealthSetupCheck` (packages + schedules + filesystem disk + result store config) stays together because none of it makes sense without the others. But `LaravelVersionCheck` and `PhpVersionCheck` being registered in `Health::checks()` are independently disableable → separate checks.

When multiple checks share structural logic (e.g., all parse the same file and run the same kind of visitor), extract a shared abstract base class rather than duplicating the parsing logic.

## When Adding a New Check

> **Start with the `adding-a-check` skill** (`.claude/skills/adding-a-check/SKILL.md`). It settles
> the two things that cannot be inferred from the request — which runner(s) the check targets, and
> whether it auto-fixes — before any code is written. Both decisions change the shape of what you
> write, so guessing means rewriting.

### 1. Create a New Check Class

Create a new class in `src/Checks/Checks/` that extends `AbstractCheck`:

```php
<?php

namespace Limenet\LaravelBaseline\Checks\Checks;

use Limenet\LaravelBaseline\Checks\AbstractCheck;
use Limenet\LaravelBaseline\Enums\CheckResult;

class MyNewCheck extends AbstractCheck
{
    public function check(): CheckResult
    {
        if (!$this->checkComposerPackages('vendor/package')) {
            return CheckResult::FAIL;
        }

        if (!$this->hasPostUpdateScript('some:command')) {
            $this->addComment('Missing script in composer.json: Add "php artisan some:command" to post-update-cmd section');
            return CheckResult::FAIL;
        }

        return CheckResult::PASS;
    }
}
```

Key points:
- Class name should be descriptive and end with `Check` (e.g., `UsesPestCheck`, `HasCompleteRectorConfigurationCheck`)
- The `name()` method is auto-derived from class name (e.g., `UsesPestCheck` → `usesPest`)
- Return one of: `CheckResult::PASS`, `CheckResult::FAIL`, or `CheckResult::WARN`
- Use `$this->addComment($message)` to provide helpful error messages when a check fails
- Error messages should be actionable and specific
- Include the file path that needs to be changed when applicable (e.g., "Missing script in composer.json" or "Add to .env.example")

### 2. Register the Check in CheckRegistry

Add your check class to the array in [src/Checks/CheckRegistry.php](src/Checks/CheckRegistry.php):

```php
use Limenet\LaravelBaseline\Checks\Checks\MyNewCheck;

private static array $checks = [
    // ... existing checks ...
    MyNewCheck::class,
];
```

Keep the array alphabetically sorted for maintainability.

### 3. Write Comprehensive Tests

Create a new test file in `tests/Checks/` named `{YourCheckName}Test.php`:

```
tests/Checks/
├── BumpsComposerCheckTest.php
├── MyNewCheckTest.php          # Your new test file
└── ...
```

**Test helpers available** (from `tests/Helpers.php`):
- `makeCheck(CheckClass::class, ?Project $project = null)` - Create a check instance (a `LaravelProject` by default)
- `makeCheckWithCollector(CheckClass::class, ?Project $project = null)` - Returns `[$check, $collector]` tuple for comment verification
- `bindFakeComposer(['package' => true/false])` - Mock composer package checks (Laravel project only)
- `makeProject(Profile::Php|Profile::WordPress, ['path' => 'contents'])` - A standalone `FilesystemProject` in a fresh temp directory; its packages come from the composer.json you write, not from `bindFakeComposer`
- `biomeWithIncludes(['**', '!dir'])` - The contents of a `biome.json` with the given `files.includes`

A helper used by more than one test file belongs in `tests/Helpers.php`, which `tests/Pest.php` loads
for every worker. Declared in a test file, it is undefined in any parallel worker that has not loaded
that file.

A check that applies outside Laravel needs tests for those profiles too — pass `makeProject(...)` as
the second argument, and give its fixtures a `"profiles"` list.

**Absence test:** Check fails when package/configuration is missing
```php
it('myNew fails when package is missing', function (): void {
    bindFakeComposer(['vendor/package' => false]);
    $this->withTempBasePath(['composer.json' => json_encode(['scripts' => []])]);

    expect(makeCheck(MyNewCheck::class)->check())->toBe(CheckResult::FAIL);
});
```

**Presence test:** Check passes when properly configured
```php
it('myNew passes when properly configured', function (): void {
    bindFakeComposer(['vendor/package' => true]);
    $composer = ['scripts' => ['post-update-cmd' => ['php artisan some:command']]];
    $this->withTempBasePath(['composer.json' => json_encode($composer)]);

    expect(makeCheck(MyNewCheck::class)->check())->toBe(CheckResult::PASS);
});
```

**Testing comments:** Use `makeCheckWithCollector()` to verify error messages
```php
it('myNew provides helpful comment when script is missing', function (): void {
    bindFakeComposer(['vendor/package' => true]);
    $this->withTempBasePath(['composer.json' => json_encode(['scripts' => []])]);

    [$check, $collector] = makeCheckWithCollector(MyNewCheck::class);
    expect($check->check())->toBe(CheckResult::FAIL);
    expect($collector->all())->toContain('Missing script in composer.json...');
});
```

### 4. Document in README.md (required — enforced by tests)

Add check documentation to [README.md](README.md) under the appropriate category. The entry must use the exact `name()` of the check (e.g., `**\`usesPest()\`**`). The test in `tests/ReadmeChecksTest.php` enforces that every registered check is documented and will fail if the README is missing any. Forgetting this step will break the test suite.

### 4a. Decide which PHP profiles the check applies to

A new check is Laravel-only by default. Override `profiles()` to return `Profile::cases()` when it
means the same in any composer project, or a subset (e.g. `[Profile::WordPress]`) when it only
exists there — see the `adding-a-check` skill. A check that runs outside Laravel must stay
framework-free (`$this->path()`, plain PHP), needs `makeProject(...)` tests for its profiles, and
gets a row in the README's "What the standalone runner checks" table, which
`tests/ReadmeProfilesTest.php` keeps in step with the registry.

### 4b. Decide whether the check belongs in the npm runner too

Ask whether the check means anything in a project with no PHP, no composer and no DDEV.

- **No** (composer, artisan, Rector, PHPStan, Spatie Health, DDEV) — stop here. Nothing to do.
- **Yes, identically** — add the TS class under `js/src/checks/`, register it in
  `js/src/checks/registry.ts`, and add a fixture with `"engines": ["php", "js"]`.
- **Yes, but with different data** — put the differing values in `policy/policy.json` under a
  split (see `ci.requiredJobs`, `ciLint.required`, `claude.allow`), have *both* checks read their
  half, and write one fixture per engine.

Policy splits are keyed by **who the value applies to**, coarsest first, so a value shared by several
profiles is written once:

| Key | Applies to |
|---|---|
| `shared` | every project, both runners |
| `composer` | every PHP profile (`laravel`, `php`, `wordpress`) |
| `laravel` / `php` / `wordpress` | that one PHP profile |
| `js` | the npm runner |

A check reads the union of the keys that cover its profile (e.g. `claude.allow.composer` +
`claude.allow.laravel` + `claude.allow.shared`). Only introduce a per-profile key where the values
actually differ; the schema is closed, so every new key also goes into `policy.schema.json`, which
`tests/Policy/PolicySchemaTest.php` validates the shipped file against.

**Any constant a check compares against belongs in `policy/`, not in the class.** That is the only
thing keeping the two runners from disagreeing about what the standard actually is. Logic stays in
the classes; values move.

### 5. Run the Full Test Suite

Always run the full test suite after adding a new check:

```bash
composer test            # serial
composer test-parallel   # the same suite across 8 workers, for a faster run
```

Adding a new check to the registry can affect other tests (e.g., tests that count total checks or iterate over all registered checks). Do not rely solely on running tests for the new check.

When **renaming** a check class, the `name()` return value changes automatically (it is derived from the class name). Update the README.md entry to match — the `ReadmeChecksTest` will catch any mismatch. Also rename the fixture directory (it must be the kebab-case of the check name, which the conformance test asserts) and, if the check exists on both sides, the `checkName` in the TS class.

Renaming or removing a check also invalidates every consumer that excluded it by the old name — the
exclude is matched against the registry, so the entry silences nothing afterwards. Nothing extra is
needed for that: `doesNotExcludeUnknownChecks` finds those entries in the consumer's
`config/baseline.php` / `.baseline.json` and `--fix` drops them. It is the reason the npm registry
builds its list inside a function instead of at module scope — the check imports the registry back,
so a top-level array would capture an uninitialised binding.

If you touched `policy/`, `fixtures/` or anything under `js/`, run the npm side too — a policy
change can break the *other* runner without touching a single PHP file:

```bash
npm run ci-lint && npm run build && npm test
```

## Available Helper Methods in AbstractCheck

### Project
- `path(string $relative = ''): string` - An absolute path in the checked project. **Use this, never `base_path()`** — the standalone runner has no application
- `profile(): Profile` - The profile being checked; branch on it when a check's *values* differ per profile (and keep those values in `policy/`)
- `policy(): Policy` - The shared policy
- `$this->project->hasComposerPackage(string $package): bool` - composer.json declares the package; unlike `checkComposerPackages()` it adds no comment
- `$this->project->state()` - The `StateStore` (`config/baseline.php` or `.baseline.json`)

### Composer Checks
- `checkComposerPackages(string|array $packages): bool` - Check if composer packages are installed
- `checkComposerScript(string $scriptName, string $match): bool` - Check if a composer script contains a string
- `hasPostUpdateScript(string $match): bool` - Check post-update-cmd scripts
- `hasPostDeployScript(string $match): bool` - Check ci-deploy-post scripts
- `getComposerJson(): ?array` - Get parsed composer.json
- `getComposerPhpVersion(): ?string` - Extract PHP version from composer.json
- `declaredComposerConstraint(string $package): ?string` - The constraint composer.json declares, from either require section
- `lockedComposerVersions(): ?array` - Package => version from composer.lock (what is installed, not what is declared), or `null` without a readable lock file
- `composerConflicts(): ComposerConflicts` (trait `InteractsWithComposerConflicts`) - The project's `conflict` entries, sorted into `obsolete()` (the installed version is past them) and `unresolved()`; empty for a library. Floors and bans are in neither
- `npmOverrides(): NpmOverrides` (trait `InteractsWithNpmOverrides`; TS: `npmOverrides()` in `js/src/support/npm-overrides.ts`) - The project's `overrides`, sorted into `obsolete()` (going by the ranges package-lock.json records, every dependent gets an allowed version without the entry) and `unresolved()`; `withoutObsolete()` is the package.json to write back. The two implementations are held together by the shared fixtures and by mirrored unit tests; change both
- `Support\NpmRange::parse(string $range): ?ConstraintInterface` - An npm range as a composer constraint. **Do not hand an npm range to `VersionParser`**: it reads `~1.2`, `1.2` and `>1.2` differently and rejects `^1.x`
- `composerPackageSatisfies(string $package, string $constraint): bool` - Whether the declared constraint *overlaps* the given one. Use for "this project might be on X"
- `composerPackageAllowsBelow(string $package, string $version): bool` - Whether the declared constraint still admits anything below `$version`. Use for a **floor** — `composerPackageSatisfies()` is not one, since `^2.0` overlaps `>=2.6` while resolving to 2.0

Note that `checkComposerPackages()` and `checkComposerScript()` add a comment as a side effect, so
they are not safe to call from an applicability guard whose comments a passing check would leak.

### NPM/Package.json Checks
- `checkNpmPackages(string|array $packages, string $packageType = 'devDependencies'): bool`
- `checkNpmScript(string $scriptName, string $match): bool`
- `getPackageJson(): ?array`

### Configuration File Checks
- `getPhpunitXml(): \SimpleXMLElement|false|null`
- `checkPhpunitEnvVar(string $name, string $expectedValue): bool`
- `getGitlabCiData(): array` - Parse .gitlab-ci.yml
- `getDdevConfig(): ?array` - Parse .ddev/config.yaml
- `getReleaseItConfig(): ?array` - Parse .release-it.json
- `loadYamlConfig(string $relativePath): ?array` - Parse a YAML file; a parse error becomes a comment and `null`, not a crash
- `loadNeonConfig(string $relativePath): ?array` - Parse a PHPStan NEON file as YAML after normalising tab indentation and `%param%` / `@service` values; `includes` are not followed
- `Support\YamlTextEditor` - Line-based edits to a YAML file that keep every untouched line (comments, quoting, `!reference` tags): `set()`, `append()`, `appendMapping()` (a mapping item, quoted per key like its siblings), `remove()`, `quoteAt()`. Keys may contain a colon, as GitLab job names (`sbom:php`) do. Used for `trivy.yaml`, `mutagen.yml` and `.gitlab-ci.yml` (`uploadsSboms`); the npm runner edits through `yaml`'s `parseDocument()` instead
- `Support\Jsonc::parse(string $source): ?JsoncNode` - Read JSONC (comments, trailing commas) keeping each value's byte offsets, for fixes that edit a JSON file in place instead of re-encoding it (`biomeIgnoresCiArtifacts`). The npm runner uses `parseJsonc()` (`js/src/support/jsonc.ts`, over `jsonc-parser`) for the same
- `Support\JsonKeyOrder::parse(string $source): ?JsonKeyOrder` (TS: `JsonKeyOrder` in `js/src/support/json-key-order.ts`) - The top-level keys of a JSON object; `sorted($order)` moves whole entries as text, so nested values keep their formatting and order. Used through `AbstractSortsJsonKeysCheck` (declare `file()` and `policyKey()`). The two implementations are held together by the shared fixtures and by mirrored unit tests; change both. Checks run alphabetically, so a fix that runs after `sorts…` and adds a missing top-level key leaves it unsorted until the next run
- `Support\JsObjectLiteral::config(string $source): ?JsNode` (TS: `configObject()` in `js/src/support/js-object-literal.ts`) - Read the object literal a JS/TS config exports (`export default {…}`, `defineConfig({…})`, `defineConfig(() => ({…}))`) keeping each member's offsets; `append()` adds a member or element in the container's own style. A scanner, not a parser — neither runner has one — so anything it cannot place comes back as `JsNode::OTHER` or `null` and the caller reports instead of editing (`viteWatchIgnoresGeneratedDirectories`). The two implementations are held together by the shared fixtures and by mirrored unit tests; change both
- `AbstractClaudeSettingsCheck` - Base for the `.claude/settings.json` checks: `readClaudeSettings()`, `writeClaudeSettings()`, `mergeMissing()` for the permission lists, and `requireHook($event, $command, $dry)`, which appends a hook next to the existing ones (`requireStopHook()` is the Stop shorthand)
- `AbstractBiomeIgnoresCheck` (TS: `BiomeIgnoresCheck` in `js/src/checks/biome-ignores-check.ts`) - Keep a set of paths out of Biome through `files.includes`: declare `ignored()`, `describe()`, optionally `consequence()` and `probes()` (the concrete paths tested against the includes — `biomeIgnoresClaudeSkills` probes a file *inside* its directory so `!dir/**` counts). The fix appends `"!<pattern>"` as a text edit

### Schedule Checks (trait `InteractsWithLaravelSchedule`, Laravel-only checks)
- `hasScheduleEntry(string $command): bool` - Check if a command is scheduled. Reads `Schedule::events()` first; on a miss it parses `routes/console.php`, `bootstrap/app.php` and `app/Console/Kernel.php` (`Schedule\EnvironmentGuardedScheduleFinder`) and accepts a `command('…')` call whose only enclosing conditions are environment guards (`isProduction()`, `isLocal()`, `environment()`, `runningUnitTests()` on the app, `config('app.env')` / `env('APP_ENV')` comparisons), since the baseline never runs in production. String commands only — an entry scheduled by class is not matched statically
- `checkPackageWithSchedule(string $package, string|array $scheduleCommands): CheckResult` - Package + schedule validation

### Comments
- `addComment(string $comment): void` - Add error message shown to user
- `getComments(): array` - Get all comments

## Rector Config Checks

Checks that read or write `rector.php` come in two families, and a change to what the baseline
mandates usually needs both:

- **`AbstractHasRectorConfigCheck`** — assert a call is present and append it when it is not.
  `fixCodeSnippet()`/`fixImports()` describe what to write; `appendToRectorChain()` (trait
  `AppendsToRectorChain`, usable by any check) splices it onto the end of the chain. When the call already exists but is incomplete, `mergeIntoArrayArgument()`
  adds the missing class constants to its array argument rather than giving up with a FAIL — see
  `HasRectorConfigWithSkipCheck`. It writes a `use` statement for every entry that ends up
  referenced by a bare short name without one, which also repairs the unimported `withSkip()` an
  older version of this fix produced; Rector rejects the whole config over those ("These rules from
  skip() do not exist"). An entry written out in full needs no import and does not get one.
- **`AbstractRemovesFromRectorConfigCheck`** — the mirror image, for a call that *used* to be
  mandated and is now wrong. Relaxing the assertion is never enough on its own: every consumer that
  already ran the old fix still carries the call, so the removal has to be active. Declare
  `methodName()`, `classShortNames()` and `removalComment()`; `RectorRemovalVisitor` strips the
  matching `X::class` arguments (direct or inside the first array argument), drops the call once
  nothing is left in it, and removes the bare `$config;` statement that can leave behind. A
  deprecated *named* argument goes the same way: override `argumentNames()` and the argument is
  removed whatever value it passes (`doesNotUseDeprecatedRectorPreparedSets`).

Do **not** gate a removal on the consumer's declared constraint for the extension. `^2.5` resolves
to 2.6.1, so the project whose config is actually broken is the one the gate would silence — it
reads the declaration, not what composer installed. A floor belongs in the check that *reports* the
constraint (`usesRector`), where being too loose is the finding; the fix path should just repair the
file.

Neither family cleans up a use-statement a removal orphans. Every project the baseline governs runs
Pint and Rector over its own tree, and both drop an unused import on the next pass, so a check that
did it too would be duplicating the linter's job on a file the linter already owns.

Both families compare class references on the **last** namespace segment, so a consumer who writes
an entry out in full counts as having it rather than getting a duplicate appended.

## Check Result Types

- `CheckResult::PASS` - Check passed successfully
- `CheckResult::FAIL` - Check failed, will increment error count and fail the command
- `CheckResult::WARN` - Optional check not configured (e.g., Pennant or Sentry if not installed)

## Periodic Checks

Some requirements can't be verified statically — they require a developer to perform a manual task on a schedule. Use `AbstractPeriodicCheck` for these.

### Adding a Periodic Check

Extend `AbstractPeriodicCheck` instead of `AbstractCheck`:

```php
class RunsMyTaskCheck extends AbstractPeriodicCheck
{
    // interval() defaults to 30 days — override only if a different period is needed
    public function interval(): CarbonInterval
    {
        return CarbonInterval::days(14);
    }

    public function isApplicable(): bool
    {
        // Return false to skip the periodic check entirely (yields WARN)
        // Use this to guard on optional packages:
        return $this->checkComposerPackages('vendor/package');
    }

    public function promptDescription(): string
    {
        return "Run 'php artisan my:command' to keep X up to date.";
    }
}
```

- `interval()` — defaults to 30 days in `AbstractPeriodicCheck`; override to change
- `isApplicable()` — defaults to `true`; return `false` to yield `WARN` (e.g., optional package not installed)
- `promptDescription()` — shown to the developer in the interactive command
- `check()` is `final` in `AbstractPeriodicCheck` — do not override; use `isApplicable()` for preconditions

### Periodic checks backed by a skill

When `promptDescription()` points at a skill (`updating-dependencies`, `auditing-laravel-idioms`),
that skill **must end with a "Record the run (last)" step** that writes the check's timestamp into
the runner's state file itself. The periodic command confirms interactively, which an agent cannot
answer, so without that step the check keeps prompting after the skill has completed. Copy the step
from `updating-dependencies` in every variant of the skill that exists:

- **PHP, Laravel** (`resources/boost/skills/`, delivered by Laravel Boost) — `config/baseline.php`,
  `periodic.<checkName>`, value from `ddev php -r 'echo date(DATE_ATOM), PHP_EOL;'`, leaving
  `excludes` untouched.
- **PHP, standalone** (`resources/standalone/skills/`, delivered by `vendor/bin/baseline
  install-skills` and `check --fix`) — `.baseline.json`, `periodic.<checkName>`, value from the same
  `ddev php -r` command, leaving `excludes` and `profile` untouched. No artisan, no Laravel wording —
  `tests/Skills/SkillInstallerTest.php` enforces it.
- **npm** (`js/skills/`) — `.baseline.json`, `periodic.<checkName>`, value from
  `node -e "console.log(new Date().toISOString())"`.

State what "completed" means for that skill (e.g. `ci-lint` passes; the report was delivered) and
say to skip the step otherwise — the date records a completed run, not an attempted one.

### How periodic state is stored

Each project's `StateStore` holds the excludes and the periodic timestamps:

- **Laravel** (`PhpConfigStateStore`) — `config/baseline.php`, `periodic` key. The file is rewritten via `PhpFileWriter::writeConfig` (nikic/php-parser) each time a check is confirmed, and read directly via `require` (bypassing Laravel's config cache) so state is always fresh. The excludes a *run* honours still come from `config('baseline.excludes')`.
- **Standalone** (`JsonStateStore`) — `.baseline.json` at the project root, the same file and shape the npm runner uses (plus an optional `profile` override); writes keep every key they do not own.

`PeriodicStateManager` is a static wrapper over the Laravel store, kept for older callers.

### Running periodic checks

```bash
# Interactive: guides through all expired periodic checks
php artisan limenet:laravel-baseline:periodic

# CI: fails for any expired periodic check (non-interactive)
php artisan limenet:laravel-baseline:check

# Standalone (non-Laravel) projects
vendor/bin/baseline periodic
vendor/bin/baseline check
```

## Commit Conventions

> **Note:** `resources/boost/guidelines/core.blade.php` is the guideline this package *ships to
> consumer projects* — including its "do not use Conventional Commits" rule. That rule applies to
> those consumers, **not** to this repository. For commits in *this* repo, follow the Conventional
> Commits convention below; it drives the release tooling. Wherever `core.blade.php` and this
> `CLAUDE.md` disagree, `CLAUDE.md` governs work on this repo.

**Use [Conventional Commits](https://www.conventionalcommits.org/).** The release tooling derives the
next version number *and* the changelog directly from commit messages, so the message format is not
cosmetic — it drives the release.

Format: `<type>(<optional scope>): <description>`

Common types:

- `feat:` — a new feature → triggers a **minor** bump and appears under "Features" in the changelog.
- `fix:` — a bug fix → triggers a **patch** bump and appears under "Bug Fixes".
- `chore:`, `docs:`, `test:`, `refactor:`, `ci:`, `build:`, `style:`, `perf:` — no release on their
  own; `perf:` is listed in the changelog.
- Breaking change → append `!` after the type (e.g. `feat!:`) or add a `BREAKING CHANGE:` footer →
  triggers a **major** bump.

**Scope the commit** so the changelog stays legible to two audiences: `feat(php|js|policy): …`.
A single version covers both artifacts, so a PHP-only `feat:` also bumps the npm package — the
scope is what tells a reader whether their side actually changed. `policy` legitimately means both.

Guidelines:

- Write the description in the imperative mood ("add check", not "added check").
- When adding a check, prefer `feat: add <checkName> check`; when fixing check behaviour, `fix: ...`.
- Anything not user-facing (internal tooling, tests, formatting) should use a non-releasing type so
  it doesn't inflate the version or clutter the changelog.

## Releases

Releases are cut with [release-it](https://github.com/release-it/release-it) — this repo dogfoods the
same `creating-a-release` skill it ships to consumers. Install the Node tooling once
(`npm install`), then run:

```bash
GITHUB_TOKEN=… npm run release
```

This single command, driven by `.release-it.json`:

1. **Picks the version** from the conventional commits since the last tag (via
   `@release-it/conventional-changelog`) — override only if needed.
2. **Writes the version** into `composer.json` (`@release-it/bumper`); `composer.json` is the single
   source of truth.
3. **Writes `CHANGELOG.md`** — the new section is generated from the conventional commits and
   committed *in the same release commit*, so each tag is self-contained.
4. **Tags** as `v${version}` (always `v`-prefixed) and pushes.
5. **Creates the GitHub release** with the generated notes as its body.

A valid `GITHUB_TOKEN` (with `repo` scope) must be in the environment, otherwise release-it can't
create the GitHub release via the API and falls back to opening a browser.

`@release-it/bumper` writes the version into **both** `composer.json` and `package.json`, keeping the
two artifacts in lockstep — the same version means the same `policy/`, which is the only
compatibility guarantee available given they share a file rather than a dependency edge.

**release-it publishes to npm** as the last step of the same run (`"npm": {"publish": true}`), so
one command produces the tag, the GitHub release and the npm version. Two details make that safe
enough to keep in one place:

- The npm plugin's *init* checks — registry reachable, authenticated, and a collaborator on
  `@limenet-ch/baseline` — run **before** anything is bumped or tagged, so the usual reason a
  publish fails is caught while a release is still cancellable.
- `allowSameVersion` is on because `@release-it/bumper` is an *external* plugin and therefore bumps
  first: by the time the npm plugin runs `npm version`, `package.json` already carries the new
  version, and without the flag npm would refuse the no-op.

If a publish still fails after the tag was pushed, do **not** retag — npm versions are immutable and
Packagist is already serving that tag. Check out the tag and re-run `npm publish` by hand once the
cause is fixed; `prepack` rebuilds `js/dist` on the way.
