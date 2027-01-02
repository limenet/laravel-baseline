# Laravel Baseline

[![Latest Version on Packagist](https://img.shields.io/packagist/v/limenet/laravel-baseline.svg?style=flat-square)](https://packagist.org/packages/limenet/laravel-baseline)
[![run-tests](https://github.com/limenet/laravel-baseline/actions/workflows/run-tests.yml/badge.svg)](https://github.com/limenet/laravel-baseline/actions/workflows/run-tests.yml)
[![Fix PHP code style issues](https://github.com/limenet/laravel-baseline/actions/workflows/fix-php-code-style-issues.yml/badge.svg)](https://github.com/limenet/laravel-baseline/actions/workflows/fix-php-code-style-issues.yml)
[![codecov](https://codecov.io/gh/limenet/laravel-baseline/graph/badge.svg?token=Q57FG1L28A)](https://codecov.io/gh/limenet/laravel-baseline)
[![Total Downloads](https://img.shields.io/packagist/dt/limenet/laravel-baseline.svg?style=flat-square)](https://packagist.org/packages/limenet/laravel-baseline)

Checks your Laravel installation against a highly opinionated baseline.

This repository ships **two runners** from one policy:

| | Composer (Laravel) | Composer (standalone) | npm |
| --- | --- | --- | --- |
| Package | `limenet/laravel-baseline` | `limenet/laravel-baseline` | `@limenet-ch/baseline` |
| For | Laravel projects (DDEV, composer) | [other PHP projects](#non-laravel-php-projects), e.g. WordPress themes | JS/TS-only projects (no PHP, no DDEV) |
| Command | `php artisan limenet:laravel-baseline:check` | `vendor/bin/baseline check` | `npx baseline check` |
| Checks | all of them | the `php` / `wordpress` profiles | [the portable subset](#js-only-projects) |

Both read `policy/`, so the version floors and required keys are defined once, and both are
executed against the shared behavioural fixtures in `fixtures/`. They are released in lockstep:
the same version number means the same policy in both ecosystems.


## Installation

You can install the package via composer:

```bash
composer require limenet/laravel-baseline
```


You can publish the config file with:

```bash
php artisan vendor:publish --tag="laravel-baseline-config"
```

## Usage

Add to your `composer.json` to run checks (and auto-fix) after every `composer update`:

```json
"post-update-cmd": [
    "@php artisan limenet:laravel-baseline:check --fix"
],
```

### Running checks

```bash
# Check only — report issues without making changes
php artisan limenet:laravel-baseline:check

# Auto-fix — apply all safe automatic fixes, then report remaining issues
php artisan limenet:laravel-baseline:check --fix
```

**Checks marked 🔧** below support `--fix`. When `--fix` is used:
- Fully fixable checks: all conditions are applied automatically.
- Partially fixable checks *(requires package installed first)*: configuration/script entries are fixed once the package is installed via `composer require`.
- Non-fixable checks: report the issue with an actionable message.

### AI guidelines & skills

The package also ships [Laravel Boost](https://laravel.com/docs/boost) resources under
`resources/boost/`: an always-on guideline (the dev loop — `ci-lint`, tests, DDEV-first
conventions) and on-demand skills (e.g. `creating-a-release`). When a project that has
`laravel/boost` installed runs `php artisan boost:install` or `php artisan boost:update --discover`,
Boost discovers and publishes these to the consuming project's coding agents automatically.

## Non-Laravel PHP projects

The same composer package also checks PHP projects that are not Laravel apps, through
`vendor/bin/baseline` instead of artisan. It runs the checks that make sense without Laravel —
composer scripts, PHPStan, Pint, plain Rector sets, DDEV, CI, editor and Claude settings — and
skips everything that needs artisan, `config/*.php` or a Laravel package.

```bash
composer require --dev limenet/laravel-baseline
```

```bash
ddev exec vendor/bin/baseline check              # report issues
ddev exec vendor/bin/baseline check --fix        # apply safe fixes, then report what is left
ddev exec vendor/bin/baseline periodic           # walk through expired periodic checks
```

Run it after every `composer update`, like the Laravel runner:

```json
"post-update-cmd": [
    "@php vendor/bin/baseline check --fix"
],
```

The runner picks a **profile** from the project:

| Profile | Detected by |
| --- | --- |
| `wordpress` | a `style.css` with a `Theme Name:` header, a root `*.php` with a `Plugin Name:` header, or a composer `type` of `wordpress-theme` / `wordpress-plugin` / `wordpress-muplugin` |
| `php` | anything else |

A Laravel application (an `artisan` file, or `laravel/framework` in `require`) is refused — use the
artisan command there, which runs the full Laravel profile. Set `"profile": "php"` or
`"profile": "wordpress"` in `.baseline.json` to override the detection.

Outside Laravel a test suite is optional: the Pest, `phpunit.xml` and pcov checks report a warning
instead of failing until `pestphp/pest` is installed, and the CI test job is not required.

State lives in `.baseline.json` at the project root, the same file and shape the npm runner uses:

```json
{
    "excludes": ["hasTrivyConfig"],
    "periodic": { "updatesDependencies": "2026-08-16T09:00:00+00:00" }
}
```

### What the standalone runner checks

Every check below also runs in Laravel projects unless marked standalone-only.

| Check | `php` | `wordpress` | Relationship to the Laravel runner |
| --- | --- | --- | --- |
| `allowsToolingInClaudeSettings` | ✓ | ✓ | requires the shared and `ddev composer` allow entries, not the artisan ones |
| `biomeFixesInCiLint` | ✓ | ✓ | identical |
| `biomeIgnoresCiArtifacts` | ✓ | ✓ | identical |
| `biomeIgnoresClaudeMd` | ✓ | ✓ | identical |
| `biomeIgnoresClaudeSkills` | ✓ | ✓ | identical |
| `biomeIgnoresDdev` | ✓ | ✓ | identical |
| `biomeUsesLocalSchema` | ✓ | ✓ | identical |
| `bumpsComposer` | ✓ | ✓ | identical |
| `callsBaseline` | ✓ | ✓ | hooks `@php vendor/bin/baseline check --fix` into `post-update-cmd` instead of the artisan command |
| `checkPhpunit` | ✓ | ✓ | warns until a test suite exists; requires only the cobertura and JUnit reports, not `APP_KEY` or the `./app` source |
| `ddevHasPcovPackage` | ✓ | ✓ | warns until `pestphp/pest` is installed |
| `ddevMutagenIgnoresNodeModules` | ✓ | ✓ | identical |
| `ddevNodeVersionIsAuto` | ✓ | ✓ | identical |
| `deniesEnvReadsInClaudeSettings` | ✓ | ✓ | identical |
| `doesNotCallPeriodicBaselineOnUpdate` | ✓ | ✓ | flags `vendor/bin/baseline periodic` instead of the artisan command |
| `doesNotExcludeUnknownChecks` | ✓ | ✓ | reads `.baseline.json`, against this profile’s checks |
| `doesNotHaveCopilotOrJunieAgentFiles` | ✓ | ✓ | identical |
| `doesNotHaveObsoleteComposerConflicts` | ✓ | ✓ | only when the composer `type` is an application (`project`, `wordpress-theme`, `wordpress-plugin`, `wordpress-muplugin`): a library's conflicts protect its consumers |
| `doesNotHaveObsoleteNpmOverrides` | ✓ | ✓ | identical |
| `doesNotSkipDeprecatedRectorRules` | ✓ | ✓ | identical |
| `doesNotUseBothBaselineRunners` | ✓ | ✓ | identical |
| `doesNotUseDeprecatedRectorPreparedSets` | ✓ | ✓ | identical |
| `doesNotUseGreaterThanOrEqualConstraints` | ✓ | ✓ | identical |
| `doesNotUsePhpCsFixer` | ✓ | ✓ | identical |
| `doesNotUsePhpInsights` | ✓ | ✓ | identical |
| `hardensNpmSupplyChain` | ✓ | ✓ | identical |
| `hasCiJobs` | ✓ | ✓ | same GitLab CI templates, without the `test` job |
| `hasEditorconfig` | ✓ | ✓ | identical |
| `hasNpmScripts` | ✓ | ✓ | identical |
| `hasRectorConfigWithAttributesSets` | ✓ | ✓ | identical |
| `hasRectorConfigWithCache` | ✓ | ✓ | identical |
| `hasRectorConfigWithImportNames` | ✓ | ✓ | identical |
| `hasRectorConfigWithPestSet` | ✓ | ✓ | identical |
| `hasRectorConfigWithPhpSets` | ✓ | ✓ | identical |
| `hasRectorConfigWithPreparedSets` | ✓ | ✓ | identical |
| `hasTrivyConfig` | ✓ | ✓ | identical |
| `isCiLintComplete` | ✓ | ✓ | identical |
| `isInstalledAsDevDependency` | ✓ | ✓ | **standalone-only**: the package belongs in `require-dev`; the Laravel runner's `isInstalledAsRegularDependency` requires `require` instead, because a Laravel app loads it at runtime |
| `nodeVersion` | ✓ | ✓ | identical |
| `phpVersionMatchesCi` | ✓ | ✓ | identical |
| `phpVersionMatchesDdev` | ✓ | ✓ | identical |
| `phpstanCoversAllPhpFiles` | ✓ | ✓ | **standalone-only** |
| `phpstanHasTmpDir` | ✓ | ✓ | identical |
| `phpstanLevelAtLeastEight` | ✓ | ✓ | identical |
| `rectorCoversAllPhpFiles` | ✓ | ✓ | **standalone-only** |
| `relaxesZshOptionsInClaudeSettings` | ✓ | ✓ | identical |
| `releaseItBumpsWordpressThemeVersion` |  | ✓ | **standalone-only**, themes only |
| `releaseItFormatsComposerJson` | ✓ | ✓ | identical |
| `reviewsComposerConflicts` | ✓ | ✓ | periodic, every 14 days; same `type` condition as `doesNotHaveObsoleteComposerConflicts`; recorded in `.baseline.json` |
| `reviewsNpmOverrides` | ✓ | ✓ | identical (periodic, every 14 days); recorded in `.baseline.json` |
| `runsCiLintHookInClaudeSettings` | ✓ | ✓ | identical |
| `runsNpmCiLintHookInClaudeSettings` | ✓ | ✓ | identical |
| `sortsComposerJson` | ✓ | ✓ | identical |
| `sortsPackageJson` | ✓ | ✓ | identical |
| `updatesDdevAddons` | ✓ | ✓ | identical |
| `updatesDependencies` | ✓ | ✓ | identical (periodic, every 30 days); recorded in `.baseline.json` |
| `uploadsSboms` | ✓ | ✓ | identical; `sbom:npm` only once there is a `package.json`, and a server job for the bedrock, sage and radicle deploys too |
| `usesPest` | ✓ | ✓ | warns until `pestphp/pest` is installed; does not require `pest-plugin-laravel` |
| `usesPestPhpstanPlugin` | ✓ | ✓ | identical |
| `usesPestRectorPlugin` | ✓ | ✓ | identical |
| `usesPhpstanExtensions` | ✓ | ✓ | identical |
| `usesPhpstanWordpress` |  | ✓ | **standalone-only** |
| `usesRector` | ✓ | ✓ | requires `rector/rector` only, not `driftingly/rector-laravel` |
| `usesReleaseIt` | ✓ | ✓ | identical |
| `viteWatchIgnoresGeneratedDirectories` | ✓ | ✓ | requires the shared and composer directories, not Laravel's `storage` and `bootstrap/cache` |
| `wordpressThemeVersionMatchesComposer` |  | ✓ | **standalone-only**, themes only |

Deliberately not run outside Laravel: everything artisan-, `config/*.php`-, schedule- or
Laravel-package-shaped (Horizon, Pulse, Telescope, Spatie Health, Boost, IDE helpers, Larastan,
`rector-laravel`), and `hasRectorConfigWithPaths` / `hasRectorConfigWithComposerBased`, whose
values assume Laravel's layout — `rectorCoversAllPhpFiles` and `phpstanCoversAllPhpFiles` take their
place.

## JS-only projects

Projects with no PHP and no DDEV use the npm runner instead. It is a second implementation, not a
wrapper: PHP cannot reach into a JS project (and by this baseline's own convention `npm` runs on
the host while artisan runs inside DDEV), so the portable checks are reimplemented in TypeScript and
kept honest by the shared fixtures rather than by shared code.

```bash
npm install --save-dev @limenet-ch/baseline
```

```bash
npx baseline check              # report issues
npx baseline check --fix        # apply safe fixes and install/update the skills, then report what is left
npx baseline periodic           # walk through expired periodic checks
npx baseline install-skills     # copy the packaged skills into .claude/skills/ without running the checks
```

Wire it into the `ci-lint` npm script so CI and the Claude Stop hook both run it — npm has no
`post-update-cmd` equivalent, and npm 12 blocks dependency lifecycle scripts by default:

```json
"scripts": {
    "ci-lint": "if [ \"$CI\" = true ]; then biome ci; else biome check --write; fi && tsc --noEmit && baseline check"
}
```

The conditional is what `biomeFixesInCiLint` requires of a project using Biome: fixes are applied
locally, while CI only reports.

State lives in `.baseline.json` at the project root (a JS project has no `config/` directory):

```json
{
    "excludes": ["hasNpmScripts"],
    "periodic": { "updatesDependencies": "2026-08-16T09:00:00.000Z" }
}
```

### What the npm runner checks

| Check | Relationship to the Laravel runner |
| --- | --- |
| `nodeVersion` | identical |
| `hardensNpmSupplyChain` | also requires `.npmrc` to exempt `@limenet-ch/baseline` from the cooldown (`min-release-age-exclude[]=@limenet-ch/baseline`, or a glob covering it), so a baseline fix lands without the 7-day wait |
| `doesNotHaveObsoleteNpmOverrides` | identical |
| `reviewsNpmOverrides` | identical (periodic, every 14 days) |
| `hasEditorconfig` | identical |
| `biomeUsesLocalSchema` | identical |
| `biomeFixesInCiLint` | identical |
| `biomeIgnoresCiArtifacts` | identical |
| `biomeIgnoresClaudeMd` | identical |
| `biomeIgnoresClaudeSkills` | identical |
| `doesNotHaveCopilotOrJunieAgentFiles` | identical |
| `doesNotUseBothBaselineRunners` | mirrored: fails when `composer.json` requires `limenet/laravel-baseline`, since the Composer runner wins |
| `allowsToolingInClaudeSettings` | requires only the shared allow entries, not the DDEV/artisan ones |
| `deniesEnvReadsInClaudeSettings` | identical |
| `runsCiLintHookInClaudeSettings` | hooks `npm run ci-lint` instead of `ddev composer run ci-lint`; the PHP runner requires the npm hook through `runsNpmCiLintHookInClaudeSettings` |
| `relaxesZshOptionsInClaudeSettings` | identical |
| `updatesDependencies` | identical (periodic, every 30 days) |
| `hasNpmScripts` | identical |
| `sortsPackageJson` | identical |
| `hasCiJobs` | same GitLab CI templates, without the `php` job |
| `hasTrivyConfig` | identical, canonical config included: its `vendor/**`, `storage/logs/` and `.ddev/` skips are inert in a JS project |
| `ciSetsNodeVersion` | **npm-only**: the Laravel runner does not register it |
| `isCiLintComplete` | asserts the JS toolchain in the npm script, not pint/phpstan in a composer script: whichever linter is installed (`biome` for `@biomejs/biome`, `eslint` for `eslint`), failing if neither is, plus `tsc` once the project has a `.ts`/`.tsx`/`.mts`/`.cts` file outside `node_modules` and dot-directories |
| `callsBaseline` | hooks the `ci-lint` npm script, since npm has no `post-update-cmd` |
| `doesNotExcludeUnknownChecks` | identical, against this runner's smaller registry: a name only the Laravel runner knows is as dead here as one that exists nowhere |
| `usesReleaseIt` | **inverted**: fails if `@release-it/bumper` is configured, because `package.json` is already release-it's source of truth |
| `uploadsSboms` | requires only `sbom:npm` (no `composer.json`, no `sbom:php`); the node and hugo deploy templates are no app deploys, so no server job; additionally requires a top-level `PHP_VERSION`, which names the image the SBOM jobs run on |
| `viteWatchIgnoresGeneratedDirectories` | requires only the shared directories (`coverage`, `playwright-report`, `.trivycache`), not `vendor`, the PHP tool caches or Laravel's `storage` |

Deliberately not ported: everything composer-, artisan-, Rector-, PHPStan- or Spatie-Health-shaped;
the DDEV checks (`ddevNodeVersionIsAuto`, `ddevMutagenIgnoresNodeModules`, …); and
`hasClaudeSettingsWithLaravelSkills` / `doesNotHaveLaravelSimplifierInClaudeSettings`, which are
vacuous without Laravel.

## Checks

This package validates your Laravel installation against the following checks:

### Testing & Quality Tools
- **`usesPest()`** - Validates Pest testing framework is configured (not PHPUnit directly)
- **`usesPestPhpstanPlugin()`** - Validates `pestphp/pest-plugin-phpstan` is installed when Pest 5+ and PHPStan are both present (warns if not applicable)
- **`usesPestRectorPlugin()`** - Validates `pestphp/pest-plugin-rector` is installed when Pest 5+ and Rector are both present (warns if not applicable)
- 🔧 **`usesRector()`** - Validates Rector automated code modernization is installed, with `rector/rector` constrained to at least `^2.9.0` — 2.9 moved the `instanceOf` and `earlyReturn` prepared sets into `codeQuality` and `codingStyle`, so below it the mandated `withPreparedSets()` call leaves those rules out — and, in a Laravel project, the `RectorLaravel` rules bundled with `rector/rector` constrained to at least `^2.9.5`, which ships rector-laravel the way it ships rector-phpunit and rector-pest and conflicts with the standalone `driftingly/rector-laravel`. A constraint that admits 2.9.5 but starts lower fails, and so does one that still requires the standalone package, since Composer keeps such a project on 2.9.4; the upgrade is `composer remove driftingly/rector-laravel`, `rector/rector` raised to `^2.9.5`, then `composer update rector/rector`. The bundled rules keep their namespace, but come from rector-laravel's unreleased `main`, which renamed `RouteActionCallableRector::NAMESPACE` — `hasRectorConfigWithConfiguredRules()` takes care of that. Only a constraint capped below 2.9.5 (e.g. `2.9.4`) still takes `driftingly/rector-laravel`, constrained to at least `^2.7.0` — `LaravelSetProvider` is gone since 2.6 and its rules arrive through `LaravelSetList::COMPOSER_BASED` instead, and 2.7 scopes the legacy event-string upgrade to event dispatcher calls, so `StringToClassConstantRector` no longer needs skipping *(partial: removes `driftingly/rector-laravel` from composer.json and raises a 2.x `rector/rector` constraint to `^2.9.5` — run `composer update rector/rector` afterward — and fixes the ci-lint script; leaves a pinned or multi-major constraint alone and never adds `driftingly/rector-laravel`)*
- **`usesLarastan()`** - Validates Larastan static analysis tool is configured
- **`usesPhpstanExtensions()`** - Validates PHPStan extensions are installed
- **`usesPhpstanWordpress()`** - Validates `szepeviktor/phpstan-wordpress` is installed, so PHPStan knows WordPress's functions, classes and hooks *(wordpress profile only)*
- **`phpstanCoversAllPhpFiles()`** - Validates PHPStan's `parameters.paths` cover every PHP file the project owns (outside `vendor/`, `node_modules/`, dot-directories and git-ignored paths); files listed in `excludePaths` count as deliberately skipped. `includes` are not followed *(php and wordpress profiles)*
- **`phpstanLevelAtLeastEight()`** - Validates PHPStan is configured to at least level 8
- 🔧 **`phpstanHasTmpDir()`** - Validates the PHPStan config sets `tmpDir: .cache/phpstan` and `.gitignore` ignores it, so CI can cache PHPStan's result between pipelines instead of losing it to the system temp directory *(sets the parameter and adds the `.gitignore` entry)*
- 🔧 **`phpstanParsesModelCastsMethod()`** - Validates `phpstan.neon` sets `parseModelCastsMethod: true`: `ModelCastsPropertyToCastsMethodRector` rewrites `protected $casts = [...]` into a `casts(): array` method, and without this parameter Larastan reads only the generated `@return array<string, string>` — not a constant array — so every cast is lost and datetime attributes report as strings *(inserts the parameter into the `parameters` block)*
- 🔧 **`checkPhpunit()`** - Validates PHPUnit configuration with coverage reports *(adds missing XML nodes and APP_KEY)*
- 🔧 **`hasRectorConfigWithComposerBased()`** - Validates Rector `withComposerBased(phpunit, symfony, laravel)` is configured *(appends call to rector.php)*
- 🔧 **`hasRectorConfigWithConfiguredRules()`** - Validates Rector `withConfiguredRule()` calls are present for `RouteActionCallableRector` and `WhereToWhereLikeRector`, and that the controller namespace is keyed by the literal `'namespace'`: the rector-laravel bundled with `rector/rector` 2.9.5+ renamed `RouteActionCallableRector::NAMESPACE` to `CONTROLLER_NAMESPACE`, so a config naming either constant aborts Rector under the other with "Undefined constant". The namespace stays configured because the bundled copy's default was rewritten by Rector's scoper *(appends the missing calls to rector.php; replaces `RouteActionCallableRector::NAMESPACE` with `'namespace'`)*
- 🔧 **`hasRectorConfigWithPreparedSets()`** - Validates Rector `withPreparedSets(deadCode, codeQuality, codingStyle, typeDeclarations, privatization)` is configured *(appends call to rector.php)*
- 🔧 **`hasRectorConfigWithCache()`** - Validates Rector `withCache(cacheDirectory: __DIR__.'/.cache/rector')` is configured and `.gitignore` ignores it, so CI can cache Rector's result between pipelines instead of losing it to the system temp directory *(appends the call, or repoints an existing one; adds the `.gitignore` entry)*
- 🔧 **`hasRectorConfigWithImportNames()`** - Validates Rector `withImportNames(importShortClasses: false)` is configured *(appends call to rector.php)*
- 🔧 **`hasRectorConfigWithPhpSets()`** - Validates Rector `withPhpSets()` is called *(appends call to rector.php)*
- 🔧 **`hasRectorConfigWithAttributesSets()`** - Validates Rector `withAttributesSets()` is called *(appends call to rector.php)*
- 🔧 **`hasRectorConfigWithRules()`** - Validates Rector `withRules([MinutesToSecondsInCacheRector, UseForwardsCallsTraitRector])` is configured *(appends call to rector.php)*
- 🔧 **`hasRectorConfigWithSets()`** - Validates Rector `withSets([LaravelBaselineSetList::REMOVE_DEFAULT_DOCBLOCKS, LaravelSetList::LARAVEL_*])` is configured with all required sets *(appends call to rector.php)*
- 🔧 **`rectorCoversAllPhpFiles()`** - Validates rector.php's `withPaths()` (plus `withRootFiles()`) cover every PHP file the project owns (outside `vendor/`, `node_modules/`, dot-directories and git-ignored paths); paths in `withSkip()` count as deliberately skipped *(php and wordpress profiles; adds `->withRootFiles()` when only root files are uncovered — which directories to process is left to the developer)*
- 🔧 **`hasRectorConfigWithPaths()`** - Validates Rector `withPaths([app, database, routes, tests])` is configured *(appends call to rector.php)*
- 🔧 **`hasRectorConfigWithPestSet()`** - Validates Rector `withSets([PestSetList::CODING_STYLE])` is configured when Pest 5+ and Rector are both present *(appends call to rector.php; warns if not applicable)*
- 🔧 **`hasRectorConfigWithSkip()`** - Validates Rector `withSkip()` contains required skipped rules (always: 6 Laravel rules; Laravel 13+: `TablePropertyToTableAttributeRector`; `AddGenericBuilderToScopesRector`, new in rector-laravel 2.6 and shipped in `LARAVEL_TYPE_DECLARATIONS`, which downgrades an already-correct `Builder<$this>` to `Builder<static>`; `MigrateToSimplifiedAttributeRector`, which rewrites working `getFooAttribute()`/`setFooAttribute()` accessors into a single `Attribute` method; when server.php exists: `ServerVariableToRequestFacadeRector`; once composer.lock has `rector/rector` 2.9.5+, whose bundled rector-laravel ships it in `LARAVEL_CODE_QUALITY`: `EloquentQueryToModelStaticMethodRector`, which rewrites `User::query()->get()` to `User::all()` and `User::query()->with()` to `User::with()` — not required earlier, since Rector aborts on a skipped rule that does not exist) *(appends an imported `withSkip()` call, or merges the missing classes into one that already exists)*

### IDE & Developer Tools
- 🔧 **`hasEditorconfig()`** - Validates `.editorconfig` exists with required settings (`root = true`, `charset`, `end_of_line`, `indent_style`, `insert_final_newline`, `trim_trailing_whitespace`) *(creates `.editorconfig` with canonical content if missing, and adds missing properties to `[*]` while keeping the project's own sections if incomplete)*
- 🔧 **`hasClaudeSettingsWithLaravelSkills()`** - Validates Claude Code settings include the Laravel agent skills plugin and marketplace *(creates/merges `.claude/settings.json`)*
- 🔧 **`doesNotHaveLaravelSimplifierInClaudeSettings()`** - Fails if the deprecated `laravel-simplifier@laravel` plugin is still enabled in `.claude/settings.json` *(removes the entry)*
- 🔧 **`deniesEnvReadsInClaudeSettings()`** - Validates `.claude/settings.json` `permissions.deny` blocks reading `.env` plus every environment that ships an encrypted file (each `.env.{env}.encrypted` in the project root requires denying `.env.{env}`); `.env.example` stays readable *(merges the deny entries)*
- 🔧 **`allowsToolingInClaudeSettings()`** - Validates `.claude/settings.json` `permissions.allow` includes the DDEV dev-loop commands (`ddev composer run ci-lint`, `ddev composer test`, and safe artisan commands: `test`, `make:*`, `route:list`, `about`, `config:show`, `ide-helper`, `optimize:clear`, `cache:clear`, `config:clear`, `route:clear`, `view:clear`) so the dev loop runs without prompts *(merges the allow entries)*
- 🔧 **`asksBeforeDestructiveDbCommandsInClaudeSettings()`** - Validates `.claude/settings.json` `permissions.ask` requires a confirmation before the artisan commands that destroy database contents (`migrate:fresh`, `migrate:refresh`, `migrate:reset`, `migrate:rollback`, `db:wipe`), covering both the `ddev artisan` and `php artisan` forms; `ask` rather than `deny` so the developer keeps an approval path *(merges the ask entries)*
- 🔧 **`runsCiLintHookInClaudeSettings()`** - Validates `.claude/settings.json` has a `Stop` hook running `ddev composer run ci-lint` *(appends the hook)*
- 🔧 **`runsNpmCiLintHookInClaudeSettings()`** - Validates `.claude/settings.json` has a `Stop` hook running `npm run ci-lint`, next to the composer one. Passes when `package.json` is missing or has no `ci-lint` script. *(appends the hook)*
- 🔧 **`relaxesZshOptionsInClaudeSettings()`** - Validates `.claude/settings.json` has a `SessionStart` hook that sets `nonomatch` and `shwordsplit` for the commands Claude Code runs. Claude writes bash, but runs it in the login shell, where zsh aborts on an unmatched glob (`grep --include=*.php`) and does not split an unquoted variable. Your own terminal is unaffected, and in bash the hook does nothing. Takes effect in the next Claude session. *(appends the hook)*
- 🔧 **`usesIdeHelpers()`** - Validates Laravel IDE Helper is configured: `post-update-cmd` runs `ide-helper:generate`, `ide-helper:models`, and `ide-helper:meta`, and `.gitignore` ignores the generated `_ide_helper.php`, `_ide_helper_models.php`, and `.phpstorm.meta.php` files *(partial: adds post-update scripts and gitignore entries if package installed)*
- 🔧 **`gitignoresLspFiles()`** - Validates `.gitignore` ignores `storage/framework/lsp-*.php`, the per-editor files the Laravel language server writes into `storage/framework` *(appends the entry, creating `.gitignore` if missing)*
- **`usesLaravelAdminer()`** - Warns if Laravel Adminer database UI is missing (optional), validates TFA confirmation and configuration when installed, whether as `limenet/laravel-adminer` or the older `onecentlin/laravel-adminer`
- 🔧 **`usesLaravelBoost()`** - Validates Laravel Boost AI development tool, including that `boost.json` lists `skills` and selects `limenet/laravel-baseline` under `packages` — without a `skills` list, `boost:update` installs no skills at all *(partial: fixes boost.json and post-update script if package installed; the skills themselves arrive with the next `boost:update`)*
- 🔧 **`laravelBoostMcpUsesDdev()`** - Validates `.mcp.json` configures the `laravel-boost` MCP server to use `ddev artisan boost:mcp` *(creates/fixes `.mcp.json`; warns if `laravel/boost` not installed)*
- 🔧 **`doesNotHaveCopilotOrJunieAgentFiles()`** - Fails if `AGENTS.md`, a `.junie` directory, or a `.github/skills` directory exist — these are generated for the Copilot/Junie Boost agents, which are no longer required *(deletes `AGENTS.md`, the `.junie` directory, and the `.github/skills` directory)*
- **`runsBoostUpdate()`** *(periodic, every 30 days)* - Warns if Laravel Boost is not installed; when installed, fails until a developer confirms running `php artisan boost:update --discover` via `limenet:laravel-baseline:periodic`
- **`followsModernLaravelIdioms()`** *(periodic, every 30 days)* - Fails until a developer confirms running the `auditing-laravel-idioms` skill, which audits typed cache getters, BackedEnum cache/session keys, and `whenFilledEnum()` for request data
- **`updatesDependencies()`** *(periodic, every 30 days)* - Fails until a developer confirms (via `limenet:laravel-baseline:periodic`) that composer & npm dependencies were updated by running the `updating-dependencies` skill — which updates in-constraint packages, reviews changelogs for project impact, and reports semver-blocked majors
- 🔧 **`usesLimenetPintConfig()`** - Validates custom Laravel Pint formatting standards *(partial: adds post-update script if package installed)*

### Laravel Features & Monitoring
- 🔧 **`usesLaravelHorizon()`** - Validates Laravel Horizon Redis queue manager *(partial: adds ci-deploy-post script if package installed)*
- **`usesLaravelPennant()`** - Warns if Laravel Pennant feature flags are missing (optional)
- 🔧 **`usesLaravelPulse()`** - Validates Laravel Pulse application monitoring *(partial: adds PULSE_ENABLED=false to phpunit.xml if package installed)*
- 🔧 **`cacheAllowsPulseSerializableClasses()`** - On Laravel 13+ with Pulse installed, validates the top-level `serializable_classes` allow-list in config/cache.php permits the classes Pulse round-trips through the cache (`stdClass`, `Illuminate\Support\Collection`, `Carbon\CarbonImmutable`) — the Laravel 13 skeleton ships `'serializable_classes' => false`, which makes every Pulse card fail in production with "tried to access a property on an incomplete object" *(adds the missing classes when the value is `false` or an incomplete array)*
- 🔧 **`usesLaravelTelescope()`** - Validates Laravel Telescope request debugging *(partial: adds post-update script and TELESCOPE_ENABLED=false to phpunit.xml if package installed)*
- 🔧 **`doesNotHaveStalePublishedAssets()`** - Fails if `public/vendor/telescope` or `public/vendor/horizon` still exists although `composer.lock` shows a release that inlines its dashboard assets (Telescope 5.10.0, Horizon 5.25.0; floors in `policy/policy.json`) or the package is no longer installed — the published copy is never updated again *(deletes the directory)*
- **`usesSpatieHealthSetup()`** - Validates Spatie Health packages, schedules, s3_health disk, and result store configuration
- 🔧 **`usesSpatieHealthHasCoreChecks()`** - Validates core health checks (CacheCheck, CpuLoadCheck, DatabaseCheck, DatabaseConnectionCountCheck, DebugModeCheck, EnvironmentCheck, HorizonCheck, QueueCheck, RedisCheck, ScheduleCheck, UsedDiskSpaceCheck) are registered *(adds missing checks to Health::checks() in AppServiceProvider)*
- 🔧 **`usesSpatieHealthHasLaravelVersionCheck()`** - Validates LaravelVersionCheck is registered in Health::checks() *(adds to AppServiceProvider)*
- 🔧 **`usesSpatieHealthHasPhpVersionCheck()`** - Validates PhpVersionCheck is registered in Health::checks() *(adds to AppServiceProvider)*
- 🔧 **`usesSpatieHealthHasReleaseAgeCheck()`** - Validates ReleaseAgeCheck is registered in Health::checks() *(adds to AppServiceProvider)*
- **`usesSpatieHealthCacheCheckCacheStore()`** - Validates CacheCheck uses the dedicated 'health-checks' cache store via `->driver('health-checks')` in AppServiceProvider and config/cache.php
- **`usesSpatieHealthQueueCheckCacheStore()`** - Validates QueueCheck: DispatchQueueCheckJobsCommand is scheduled everyMinute(), uses the dedicated 'health-checks' file cache store in AppServiceProvider and config/cache.php
- **`usesSpatieHealthQueueCheckHorizonQueues()`** - Validates QueueCheck registers all queues from config/horizon.php via onQueue() (requires laravel/horizon)
- **`usesSpatieHealthScheduleCheckCacheStore()`** - Validates ScheduleCheck uses the dedicated 'health-checks' cache store in both AppServiceProvider and config/cache.php
- 🔧 **`usesSpatieHealthScheduleCheckHeartbeat()`** - Validates ScheduleCheck is configured with `heartbeatMaxAgeInMinutes(2)` to prevent false positives *(appends the call to ScheduleCheck in AppServiceProvider)*
- **`usesSpatieBackup()`** - Validates Spatie Backup database backups with comprehensive config validation

The schedule entries these checks require are read from the booted application. An entry that is
only registered in some environments — inside `if (app()->isProduction())`, `App::environment(...)`
or a `config('app.env')` comparison — is found by parsing `routes/console.php`, `bootstrap/app.php`
and `app/Console/Kernel.php` instead, as long as it schedules the command by name rather than by
class.

### Infrastructure & Dependencies
- **`usesPredis()`** - Validates Predis Redis client is installed
- **`isLaravelVersionMaintained()`** - Validates Laravel 12+ is used
- 🔧 **`doesNotUseSail()`** - Validates Sail is NOT used *(partial: deletes docker-compose.yml; run `composer remove laravel/sail` manually)*
- 🔧 **`doesNotUsePhpCsFixer()`** - Validates PHP CS Fixer is NOT used directly — Pint is the formatter *(removes the `friendsofphp/php-cs-fixer` composer.json entry, `php-cs-fixer` ci-lint entries and `.php-cs-fixer.cache`; removes `.php-cs-fixer.php` / `.php-cs-fixer.dist.php` only once a `pint.json` exists, so hand-tuned rules are never lost; run `composer update` afterward)*
- 🔧 **`doesNotUsePhpInsights()`** - Validates PHP Insights is NOT used *(removes the `nunomaduro/phpinsights` composer.json entry, leftover ci-lint script entries, and config/insights.php; run `composer update` afterward to sync composer.lock)*
- **`doesNotUseSpatiePasskeysWithFortify()`** - Fails if both `spatie/laravel-passkeys` and `laravel/fortify` are installed, as they overlap in authentication responsibility
- **`doesNotUseBothBaselineRunners()`** - Fails when `package.json` also declares `@limenet-ch/baseline`: the npm runner is the fallback for projects this package cannot reach, and in a Laravel project this one wins (reports the `npm uninstall` to run; never uninstalls for you)
- **`doesNotUseHorizonWatcher()`** - Validates Spatie Horizon Watcher is NOT installed
- **`doesNotUseOnecentlinLaravelAdminer()`** - Fails while `onecentlin/laravel-adminer` is installed: [`limenet/laravel-adminer`](https://github.com/limenet/laravel-adminer) is the maintained fork, closed by default and kept on the current Adminer release (reports the commands to run; warns instead while composer.json still allows PHP below 8.5, which the fork requires)
- 🔧 **`doesNotUseGreaterThanOrEqualConstraints()`** - Validates no `>=` version constraints in composer.json (use `^` or `~` instead) *(replaces `>=X.Y` with `^X.Y` in composer.json)*
- 🔧 **`doesNotHaveObsoleteComposerConflicts()`** - Fails when a `conflict` entry in composer.json only excludes versions older than the one in `composer.lock`, e.g. `"brianium/paratest": "7.26.1"` with 7.29.0 installed: the release it was skipping has been superseded. Floors (`<6.4.12`) and bans (`*`) are deliberate and left alone, and so are the conflicts of a library, which protect its consumers *(removes the obsolete entries; run `composer update --lock` afterward to sync composer.lock)*
- **`reviewsComposerConflicts()`** *(periodic, every 14 days)* - Only applies while composer.json has `conflict` entries that `composer.lock` cannot prove obsolete, such as a cap (`>=8.0`) or a skipped release nothing newer has replaced yet; fails until a developer confirms (via `limenet:laravel-baseline:periodic`) that each listed entry is still needed

### CI/CD & Deployment
- **`hasCiJobs()`** - Validates GitLab CI pipeline jobs are properly configured (the `test` job may extend either `.test` or `.test_db`)
- 🔧 **`hasTrivyConfig()`** - Validates Trivy security scanning CI job, `trivy.yaml` (scanners, skip-files, skip-dirs, ignorefile, cache.dir, telemetry/VEX/dependency-tree flags, and `pkg.include-dev-deps` so development dependencies are reported instead of silently skipped), presence of `.trivyignore.yaml`, and `.trivycache/` in `.gitignore` *(creates/merges trivy.yaml, creates an empty .trivyignore.yaml, appends to .gitignore, and adds CI job)*
- **`callsSentryHook()`** - Warns if Sentry error tracking is missing (optional)
- 🔧 **`uploadsSboms()`** - Validates CycloneDX SBOMs are uploaded to Dependency-Track through `limenet/ci-cd-templates`' `laravel/sbom.yml`: the include, the `sbom` stage, `sbom:php` / `sbom:npm` for each manifest present, and for every environment an SSH deploy job — one extending a template of an app deploy file the pipeline includes (`laravel/deploy.yml`, `wordpress/deploy_bedrock.yml`, `wordpress/deploy_sage.yml`, `wordpress_radicle/deploy.yml`; not the same-named templates of `hugo/` or `node/`) and with a `DEPLOY_HOST` in the file — deploys to (its own `environment`, else the template's — `.deploy_tagged` is `production`), a job extending `.sbom_server` running in that environment with `action: prepare` (for the environment-scoped `SSH_KNOWN_HOSTS`, without recording a deployment), a valid `SBOM_SERVER_NAME`, and the deploy job's own `DEPLOY_HOST` / `DEPLOY_USER` / `DEPLOY_SSH_PORT` *(appends the include, stage, and missing jobs as text, so comments and `!reference` tags survive; adds the environment to a server job named after it; leaves a mismatched variable or server name to you)*
- **`phpVersionMatchesCi()`** - Validates PHP version consistency with CI configuration
- **`isCiLintComplete()`** - Validates complete linting pipeline
- 🔧 **`doesNotSkipDeprecatedRectorRules()`** - Fails while `rector.php` still lists a rule in `withSkip()` that Rector 2.9 deleted, which breaks the config: `StringToClassConstantRector` (skipped because rector-laravel's legacy event sets rewrote any matching string, so `view('auth.login')` became `Login::class`, until rector-laravel 2.7 replaced it with a rule scoped to event dispatcher calls) and `FlipTypeControlToUseExclusiveTypeRector` *(removes the entry, plain or keyed by paths, and the call once nothing is left in it; the orphaned import is left to Pint/Rector)*
- 🔧 **`doesNotUseDeprecatedRectorPreparedSets()`** - Fails while `rector.php` passes `instanceOf`, `earlyReturn`, `if` or `naming` to `withPreparedSets()`: Rector 2.9 no longer applies them and warns on every run, and their rules moved into `codeQuality` and `codingStyle`, which `hasRectorConfigWithPreparedSets()` already requires *(removes the arguments, and the call once nothing is left in it)*
- 🔧 **`doesNotUseRectorSetProviders()`** - Fails while `rector.php` still passes `LaravelSetProvider` to `withSetProviders()`: `driftingly/rector-laravel` 2.6.0 deleted the class, so Rector aborts before doing any work, and `withComposerBased(laravel: true)` already loads the rules it used to provide *(removes the argument, and the call once nothing is left in it; the orphaned import is left to Pint/Rector)*
- 🔧 **`doesNotDuplicateRectorSetRules()`** - Fails while `rector.php` lists `AddGenericReturnTypeToRelationsRector` in `withRules()`: it already ships in `LaravelSetList::LARAVEL_TYPE_DECLARATIONS`, which `hasRectorConfigWithSets()` mandates, and Rector 2.6 warns about the duplicate *(removes the entry; the orphaned import is left to Pint/Rector)*
- **`doesNotUseIgnition()`** - Validates Ignition debugger is NOT installed

### Local Development
- **`phpVersionMatchesDdev()`** - Validates PHP version consistency with DDEV
- 🔧 **`nodeVersion()`** - Validates the project pins Node >= 24 (the current LTS) in both `package.json` `engines.node` and `.nvmrc`, compatible with each other *(creates the missing constraint — establishing Node 24 when none is declared — and bumps a declaration that allows anything older to 24; a newer line such as Node 26 is left alone, and a conflict between existing `engines.node` and `.nvmrc` is reported, not auto-resolved)*
- 🔧 **`hardensNpmSupplyChain()`** - Hardens npm against supply-chain attacks: requires `package.json` `engines.npm` >= 12 (npm 12 blocks dependency lifecycle scripts by default and refuses git/remote deps), `.npmrc` `engine-strict=true` so that requirement is enforced rather than advisory, and `.npmrc` `min-release-age=7` for a 7-day install cooldown that skips freshly-published (potentially compromised) versions *(sets `engines.npm` to `^12`, and upserts both `.npmrc` keys while preserving existing lines)*
- 🔧 **`doesNotHaveObsoleteNpmOverrides()`** - Fails when an `overrides` entry in `package.json` no longer changes anything, going by the ranges `package-lock.json` records: every dependent would get a version the entry allows without it, e.g. `"undici": "^7.29.1"` once release-it asks for 7.30.2 itself, or nothing depends on the package any more. An entry with a version selector (`foo@^1`), a value that is not a semver range, or a package several entries target is never judged obsolete *(removes the obsolete entries; run `npm install` afterward to sync package-lock.json)*
- **`reviewsNpmOverrides()`** *(periodic, every 14 days)* - Only applies while `package.json` has `overrides` that `package-lock.json` cannot prove obsolete, such as a pin that holds a package back or a version its dependents do not allow yet; fails until a developer confirms (via `limenet:laravel-baseline:periodic`) that each listed entry is still needed
- 🔧 **`ddevHasPcovPackage()`** - Validates DDEV coverage configuration *(adds pcov to webimage_extra_packages and creates .ddev/php/90-custom.ini)*
- **`ddevHasRedisAddon()`** - Validates DDEV Redis addon is installed and at minimum version 2.2.0
- 🔧 **`ddevMutagenIgnoresNodeModules()`** - Validates DDEV Mutagen sync configuration *(creates mutagen.yml and fixes .gitignore)*
- 🔧 **`ddevNodeVersionIsAuto()`** - Validates `.ddev/config.yaml` sets `nodejs_version: auto` so DDEV derives the Node version from the project's `.nvmrc` instead of pinning its own *(sets `nodejs_version: auto`, preserving surrounding comments and formatting)*
- **`updatesDdevAddons()`** - Fails if any installed DDEV add-on (`.ddev/addon-metadata/*/manifest.yaml`) has an `install_date` older than 3 months; comment shows the `ddev add-on get <repository>` command to refresh each stale add-on

### Build & Release
- 🔧 **`bumpsComposer()`** - Validates automatic composer dependency bumping *(adds `composer bump` to post-update-cmd)*
- 🔧 **`releaseItBumpsWordpressThemeVersion()`** - Validates `.release-it.json` has an `after:bump` hook that rewrites the `Version:` header of `style.css`, so a release bumps the theme along with composer.json *(wordpress profile, themes only; adds a `node -e` one-liner from `policy/policy.json` to the hooks)*
- 🔧 **`releaseItFormatsComposerJson()`** - Validates that a project using Biome has an `after:bump` hook in `.release-it.json` that formats `composer.json` with Biome. `@release-it/bumper` re-serialises the whole file and expands short arrays, so without the hook a release commit can fail `biome ci` in the tag pipeline. A hook counts when it runs `biome` with `--write` or `--fix` and names `composer.json`. Passes when `@biomejs/biome` is not in `package.json`; warns without a `.release-it.json`. *(adds `npx biome check --write --no-errors-on-unmatched composer.json` to the hooks, keeping existing ones)*
- 🔧 **`usesReleaseIt()`** - Validates automated release management *(partial: creates/fixes .release-it.json and adds release npm script if packages installed)*
- 🔧 **`wordpressThemeVersionMatchesComposer()`** - Validates the `Version:` header in `style.css` matches `composer.json`'s `version`, which `@release-it/bumper` keeps current *(wordpress profile, themes only; rewrites the header from composer.json, or seeds composer.json's `version` from the theme when it has none)*
- 🔧 **`sortsComposerJson()`** - Validates the top-level keys of `composer.json` follow one order: that of Laravel's skeleton, extended (`manifestKeyOrder.composerJson` in `policy/policy.json`). Keys the policy does not list go last, alphabetically. Nested keys are left alone, because their order is part of `composer.lock`'s content hash *(moves the top-level entries, leaving their formatting as it is)*
- 🔧 **`sortsPackageJson()`** - Validates the top-level keys of `package.json` follow the order of sort-package-json, which is also the one Biome's `useSortedPackageJson` assist applies (`manifestKeyOrder.packageJson` in `policy/policy.json`). Keys the policy does not list go last, alphabetically. Nested keys are left alone *(moves the top-level entries, leaving their formatting as it is)*
- **`hasNpmScripts()`** - Validates required npm build scripts
- 🔧 **`biomeFixesInCiLint()`** - Validates that the `ci-lint` npm script of a project using Biome fixes locally and only reports in CI: `if [ "$CI" = true ]; then biome ci; else biome check --write; fi`, with paths or other steps around it as needed. `biome ci` alone never fixes anything, and `biome check --write` alone fixes CI's own checkout, so the job passes on unformatted code. Passes when `@biomejs/biome` is not in `package.json`. *(rewrites a plain `biome ci` or `biome check [--write]` step in place, keeping its paths and the other steps; a step with other options, or one that reaches Biome through another npm script, is only reported)*
- 🔧 **`biomeIgnoresCiArtifacts()`** - Validates that `biome.json`, when the project has one, keeps Biome away from the files a CI runner leaves in the project root — `metadata.json`, which the GitLab runner extracts with the cache key whenever it restores a cache. Evaluates `files.includes` the way Biome does (in order, last match wins, no `includes` meaning every file), so an allowlist that never reaches the root passes. *(appends `"!metadata.json"` to the end of `files.includes` as a targeted text edit; a config without `files.includes` is only reported)*
- 🔧 **`biomeIgnoresClaudeMd()`** - Validates that `biome.json`, when the project has one, keeps Biome away from `CLAUDE.md`, which Laravel Boost regenerates on `boost:update`; Biome 2.6+ formats Markdown, so the two would keep rewriting each other's output. Evaluates `files.includes` like `biomeIgnoresCiArtifacts()`, so `!**/CLAUDE.md` or `!**/*.md` count as well. *(appends `"!CLAUDE.md"` to the end of `files.includes` as a targeted text edit; a config without `files.includes` is only reported)*
- 🔧 **`biomeIgnoresClaudeSkills()`** - Validates that `biome.json`, when the project has one, keeps Biome away from `.claude/skills`. The skills there are installed copies, and Biome 2.6+ formats Markdown, inserting a blank line after the frontmatter's opening `---` that breaks them. Evaluates `files.includes` like `biomeIgnoresCiArtifacts()`, probing a skill file inside the directory, so `!.claude`, `!.claude/skills/**` or `!**/*.md` count as well. *(appends `"!.claude/skills"` to the end of `files.includes` as a targeted text edit; a config without `files.includes` is only reported)*
- 🔧 **`biomeIgnoresDdev()`** - Validates that `biome.json`, when the project has one, keeps Biome away from `.ddev`, whose files DDEV writes and owns; Biome 2.6+ formats YAML and re-indents the add-on manifests DDEV generates. Evaluates `files.includes` like `biomeIgnoresCiArtifacts()`, probing `.ddev/config.yaml`, so `!.ddev/**` or `!**/.ddev` count as well. *(appends `"!.ddev"` to the end of `files.includes` as a targeted text edit; a config without `files.includes` is only reported)*
- 🔧 **`biomeIgnoresLaravelLangFiles()`** - Validates that `biome.json`, when the project has one, keeps Biome away from Laravel's JSON translation files (`lang/*.json`, `resources/lang/*.json`), which translation tooling maintains and Biome's formatter would otherwise churn. Evaluates `files.includes` like `biomeIgnoresCiArtifacts()`, probing each pattern with `en` and with every lang file the project has, so excluding only some locales still fails. *(appends `"!lang/*.json"` / `"!resources/lang/*.json"` to the end of `files.includes` as a targeted text edit; a config without `files.includes` is only reported)*
- 🔧 **`biomeUsesLocalSchema()`** - Validates that `biome.json`, when the project has one, points `$schema` at `./node_modules/@biomejs/biome/configuration_schema.json` rather than a version-pinned remote URL, so the schema follows the installed Biome instead of needing a manual bump on every update. Passes when the project does not use Biome. *(rewrites or inserts the `$schema` line as a targeted text edit, leaving the rest of the file — comments included — byte-identical, since Biome formats `biome.json` itself)*
- 🔧 **`viteWatchIgnoresGeneratedDirectories()`** - Validates that `vite.config.*`, when the project has one, lists the generated directories in `server.watch.ignored`, so the dev server does not hold file watches on them or reload when a test run or a cache write touches them. Vite itself only skips `.git`, `node_modules`, `test-results`, its cache and its build output. Required everywhere: `**/coverage/**`, `**/playwright-report/**`, `**/.trivycache/**`; in every PHP profile also `**/vendor/**`, `**/.cache/**`, `**/.phpunit.cache/**`, `**/.ddev/**`; in Laravel also `**/storage/**`, `**/bootstrap/cache/**` (all from `policy/policy.json`). Vite matches these globs against absolute paths, so they cannot be anchored to the project root: `**/vendor/**` also covers `resources/views/vendor`, `lang/vendor` and `public/vendor`. Passes when the project has no Vite config. *(appends the missing entries to an existing `ignored` array, or inserts the missing `server` / `watch` / `ignored` level into the exported object literal, as a targeted text edit in the file's own indentation and quoting; a config that is not a plain object literal — a function with a body, a variable, a spread — is only reported)*

### Security & Configuration
- 🔧 **`modelShouldBeStrict()`** - Validates `Model::shouldBeStrict()` is called in AppServiceProvider with `true`, no argument, or a dynamic expression (not `false`) *(adds `Model::shouldBeStrict(! app()->isProduction())` to boot())*
- 🔧 **`formRequestFailOnUnknownFields()`** - Validates `FormRequest::failOnUnknownFields()` is called in AppServiceProvider (Laravel ≥13.6 only; warns on older versions) *(adds `FormRequest::failOnUnknownFields(! app()->isProduction())` to boot())*
- **`hasDailyLogging()`** - Validates logging uses `daily` channel (directly or via `stack`)
- **`hasEncryptedEnvFile()`** - Validates encrypted environment file exists
- **`usesReadableEncryptedEnvFile()`** - Validates the encrypted env file uses the readable line-per-variable format produced by `ddev artisan env:encrypt --readable` (variable names stay visible in diffs), not the opaque blob format. Passes when no encrypted file exists (existence is `hasEncryptedEnvFile`'s concern).
- **`doesNotHaveStrayEnvFiles()`** - Fails if a plaintext `.env*` file other than `.env`, `.env.example`, `.env.testing`, `.env.vite` or an encrypted `.env.*.encrypted` sits in the project root (allowlist in `policy/policy.json`). A gitignored `.env.production` left behind by `env:decrypt` is an unreviewed second copy of production secrets; re-encrypt any changes with `ddev artisan env:encrypt --readable`, then delete it.
- **`doesNotPinOldMailTemplate()`** - Fails if a published mail view that pins the old template (`resources/views/vendor/mail/html/themes/default.css` or `html/header.blade.php`) exists, preventing adoption of Laravel's modernized mail template.
- 🔧 **`callsBaseline()`** - Validates self-validation runs after updates *(adds/upgrades post-update-cmd entry to include `--fix`)*
- 🔧 **`doesNotExcludeUnknownChecks()`** - Fails when `config/baseline.php` excludes a name no registered check answers to: excludes are matched against the registry, so an entry left behind by a check this package renamed or removed silences nothing and only hides that the exclusion is no longer in force *(drops the dead entries, leaving the remaining excludes and the periodic state intact)*
- **`doesNotCallPeriodicBaselineOnUpdate()`** - Fails if `php artisan limenet:laravel-baseline:periodic` is in the `post-update-cmd` scripts (it shouldn't be — periodic checks fail CI automatically when expired)
- 🔧 **`doesNotHaveGuidelinesScript()`** - Fails if the removed `php artisan limenet:laravel-baseline:guidelines` command is still in `post-update-cmd` (removed in v2.1.0) *(removes the entry from composer.json)*
- 🔧 **`isInstalledAsRegularDependency()`** - Validates `limenet/laravel-baseline` is in `require` (not `require-dev`), since a Laravel app loads it at runtime *(moves from require-dev to require in composer.json)*
- 🔧 **`isInstalledAsDevDependency()`** - Validates `limenet/laravel-baseline` is in `require-dev` (not `require`): outside Laravel it is only a development tool, so a `--no-dev` deploy leaves it out *(php and wordpress profiles; moves from require to require-dev in composer.json)*
- 🔧 **`usesLaravelLang()`** - Validates `laravel-lang/lang` dev dependency is installed with `lang:update` and pint in post-update scripts *(partial: adds post-update scripts if package in require-dev)*

## Testing

```bash
composer test
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](../../security/policy) on how to report security vulnerabilities.

## Credits

- [Linus Metzler](https://github.com/limenet)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
