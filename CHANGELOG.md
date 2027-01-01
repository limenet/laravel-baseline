# Changelog

All notable changes to `laravel-baseline` will be documented in this file.


## [2.32.0](https://github.com/limenet/laravel-baseline/compare/v2.31.0...v2.32.0) (2027-01-01)

### Features

* add sortsPackageJson check ([08c545b](https://github.com/limenet/laravel-baseline/commit/08c545bf71fc1c43c2e7b5977cf222dbd47ead0c))
* **php:** add doesNotUseOnecentlinLaravelAdminer check ([e6df532](https://github.com/limenet/laravel-baseline/commit/e6df5321f7b3e48d8424987fe1445c0f26e42d6d))
* **php:** add sortsComposerJson check ([0ad5303](https://github.com/limenet/laravel-baseline/commit/0ad5303e80cdc25659893f276499ebdc882ac5e8))
* **skill:** keep the machine awake during a release and stop DDEV afterwards ([9bf26bd](https://github.com/limenet/laravel-baseline/commit/9bf26bdc76559e482b2df0bca7602173a4aaa645))

## [2.31.0](https://github.com/limenet/laravel-baseline/compare/v2.30.0...v2.31.0) (2026-12-30)

### Features

* **php:** add releaseItFormatsComposerJson check ([dcfd488](https://github.com/limenet/laravel-baseline/commit/dcfd488214de0064a874935c6f43cfdde17a7985))
* **php:** add runsNpmCiLintHookInClaudeSettings check ([765359d](https://github.com/limenet/laravel-baseline/commit/765359d201edaa0e94d0c2a412120a0795742600))

## [2.30.0](https://github.com/limenet/laravel-baseline/compare/v2.29.0...v2.30.0) (2026-12-28)

### Features

* add biomeFixesInCiLint check ([fe27d8c](https://github.com/limenet/laravel-baseline/commit/fe27d8c0b15f1980fcee91629cda1771114859f0))
* **policy:** add doesNotHaveObsoleteNpmOverrides and reviewsNpmOverrides checks ([19e568a](https://github.com/limenet/laravel-baseline/commit/19e568a216b2210608378427478fbf527b427d88))

### Bug Fixes

* **php:** enable Boost skills in usesLaravelBoost ([020e1bc](https://github.com/limenet/laravel-baseline/commit/020e1bc7233122b0e48db5f989ac3c07fbfbbb4e))

## [2.29.0](https://github.com/limenet/laravel-baseline/compare/v2.28.1...v2.29.0) (2026-12-23)

### Features

* **php:** skip EloquentQueryToModelStaticMethodRector ([714c3e1](https://github.com/limenet/laravel-baseline/commit/714c3e189d3aa076d77b89452a1c89b97ce27da1))

## [2.28.1](https://github.com/limenet/laravel-baseline/compare/v2.28.0...v2.28.1) (2026-12-22)

### Bug Fixes

* **php:** key RouteActionCallableRector's namespace by its literal for the rector-laravel bundled with Rector 2.9.5 ([51a6151](https://github.com/limenet/laravel-baseline/commit/51a6151c8004f6f92dd18eef920cc4d0e87a4a78))

## [2.28.0](https://github.com/limenet/laravel-baseline/compare/v2.27.2...v2.28.0) (2026-12-22)

### Features

* **php:** move Laravel projects to the rector-laravel bundled with Rector 2.9.5 ([4115a78](https://github.com/limenet/laravel-baseline/commit/4115a780e71ec65787825522726408772ce4e7cf))

## [2.27.2](https://github.com/limenet/laravel-baseline/compare/v2.27.0...v2.27.2) (2026-12-15)

### Bug Fixes

* require server SBOMs only for deploy templates of included app deploy files ([3960a68](https://github.com/limenet/laravel-baseline/commit/3960a68165bf86ea28aeaecb33cd3f835326d864))

## [2.27.1](https://github.com/limenet/laravel-baseline/compare/v2.27.0...v2.27.1) (2026-12-15)

### Bug Fixes

* require server SBOMs only for deploy templates of included app deploy files ([3960a68](https://github.com/limenet/laravel-baseline/commit/3960a68165bf86ea28aeaecb33cd3f835326d864))

## [2.27.0](https://github.com/limenet/laravel-baseline/compare/v2.26.0...v2.27.0) (2026-12-15)

### Features

* **php:** add doesNotHaveObsoleteComposerConflicts and reviewsComposerConflicts checks ([487f4fc](https://github.com/limenet/laravel-baseline/commit/487f4fca4b4e36c8f9e8c5a2f1b30dcfa35865b6))

### Bug Fixes

* require server SBOMs only for deploy jobs with a DEPLOY_HOST ([46cbfc2](https://github.com/limenet/laravel-baseline/commit/46cbfc2b7e343e40a539635d2adad542ca04ce62))

## [2.26.0](https://github.com/limenet/laravel-baseline/compare/v2.25.0...v2.26.0) (2026-12-04)

### Features

* **php:** raise supported Laravel and PHP versions in health checks ([84055ec](https://github.com/limenet/laravel-baseline/commit/84055ec7ccb8b6c5358233c50787fb6889d76a8c))
* **policy:** add viteWatchIgnoresGeneratedDirectories check ([692eb0c](https://github.com/limenet/laravel-baseline/commit/692eb0c55b4408aa055cbe0fa369da43d04ad8f1))

## [2.25.0](https://github.com/limenet/laravel-baseline/compare/v2.24.0...v2.25.0) (2026-11-27)

### Features

* **policy:** allow the Playwright MCP server in Claude settings ([6ef856a](https://github.com/limenet/laravel-baseline/commit/6ef856a23fbed375c2ca86206c122da6dbb48d13))

### Bug Fixes

* **php:** count schedule entries behind environment guards as present ([3d4abad](https://github.com/limenet/laravel-baseline/commit/3d4abad600b584ec95cca2c82f1dad649717d10c))

## [2.24.0](https://github.com/limenet/laravel-baseline/compare/v2.23.0...v2.24.0) (2026-11-27)

### Features

* **php:** tell Boost agents to split method chains and long signatures one item per line ([2df6068](https://github.com/limenet/laravel-baseline/commit/2df60688127c748c0457cef80e7c16b17041caff))
* **php:** treat limenet-namespace projects as solo projects in the guideline ([8f5b7c9](https://github.com/limenet/laravel-baseline/commit/8f5b7c903a0ee2583ca5fb8fb033759629f55b83))
* **policy:** keep non-critical Trivy ignores valid for at least three weeks ([0af710c](https://github.com/limenet/laravel-baseline/commit/0af710c81c1624df3c41bae0ef5574c713e0fcaf))

## [2.23.0](https://github.com/limenet/laravel-baseline/compare/v2.21.0...v2.23.0) (2026-11-27)

### Features

* **php:** add doesNotHaveStalePublishedAssets check ([866a6d4](https://github.com/limenet/laravel-baseline/commit/866a6d462e03d0748aca30ff97da70f4d5d51752)), references [laravel/telescope#1598](https://github.com/laravel/telescope/issues/1598)
* **php:** add doesNotUseDeprecatedRectorPreparedSets check ([fd4281b](https://github.com/limenet/laravel-baseline/commit/fd4281b920eaccf64be31e6b0365f7676083dc6b))

### Bug Fixes

* **php:** require rector/rector ^2.9.0 ([22a50f2](https://github.com/limenet/laravel-baseline/commit/22a50f263f26c621740951158b6809ce2276ef95))
* **php:** strip Rector 2.9-deleted rules from withSkip in any profile ([d7f81a5](https://github.com/limenet/laravel-baseline/commit/d7f81a5f7117d59f2d810122ac0e8b5cfa9dc559))

## [2.22.0](https://github.com/limenet/laravel-baseline/compare/v2.21.0...v2.22.0) (2026-11-27)

### Features

* **php:** add doesNotHaveStalePublishedAssets check ([866a6d4](https://github.com/limenet/laravel-baseline/commit/866a6d462e03d0748aca30ff97da70f4d5d51752)), references [laravel/telescope#1598](https://github.com/laravel/telescope/issues/1598)
* **php:** add doesNotUseDeprecatedRectorPreparedSets check ([fd4281b](https://github.com/limenet/laravel-baseline/commit/fd4281b920eaccf64be31e6b0365f7676083dc6b))

### Bug Fixes

* **php:** require rector/rector ^2.9.0 ([22a50f2](https://github.com/limenet/laravel-baseline/commit/22a50f263f26c621740951158b6809ce2276ef95))
* **php:** strip Rector 2.9-deleted rules from withSkip in any profile ([d7f81a5](https://github.com/limenet/laravel-baseline/commit/d7f81a5f7117d59f2d810122ac0e8b5cfa9dc559))

## [2.21.0](https://github.com/limenet/laravel-baseline/compare/v2.20.1...v2.21.0) (2026-11-20)

### Features

* **policy:** add uploadsSboms check ([12c987a](https://github.com/limenet/laravel-baseline/commit/12c987af97fdfd432419594206dd4e45a068bbdc))

## [2.20.1](https://github.com/limenet/laravel-baseline/compare/v2.20.0...v2.20.1) (2026-11-17)

### Bug Fixes

* **php:** stop requiring the deprecated StringToClassConstantRector skip ([ca5093d](https://github.com/limenet/laravel-baseline/commit/ca5093d7aeba1a476e8a050c3f9ded5b217c7bc9))

## [2.20.0](https://github.com/limenet/laravel-baseline/compare/v2.19.0...v2.20.0) (2026-11-17)

### Features

* **policy:** add biomeIgnoresClaudeMd check ([0d30d9e](https://github.com/limenet/laravel-baseline/commit/0d30d9edbac46b18e3098d1e98bd7861f6609dfb))

## [2.19.0](https://github.com/limenet/laravel-baseline/compare/v2.18.0...v2.19.0) (2026-11-17)

### Features

* **policy:** add biomeIgnoresClaudeSkills and biomeIgnoresDdev checks ([4237eac](https://github.com/limenet/laravel-baseline/commit/4237eac4153523b8cf2d0a6c486de36d0ba4da80))

## [2.18.0](https://github.com/limenet/laravel-baseline/compare/v2.17.0...v2.18.0) (2026-10-15)

### Features

* **php:** add hasRectorConfigWithCache and phpstanHasTmpDir checks ([8a823e7](https://github.com/limenet/laravel-baseline/commit/8a823e78c02225f90ec0f9865804c199931033c7))

## [2.17.0](https://github.com/limenet/laravel-baseline/compare/v2.16.0...v2.17.0) (2026-10-08)

### Features

* **php:** add biomeIgnoresLaravelLangFiles check ([b1aebbc](https://github.com/limenet/laravel-baseline/commit/b1aebbcc4a78d127f67c015bb1968900fa806ca0))

### Bug Fixes

* **policy:** allow .env.vite in doesNotHaveStrayEnvFiles ([5b332c3](https://github.com/limenet/laravel-baseline/commit/5b332c3758083a9ef3a52aec4e2c645e8233e193))

## [2.16.0](https://github.com/limenet/laravel-baseline/compare/v2.15.1...v2.16.0) (2026-10-04)

### Features

* **php:** add doesNotHaveStrayEnvFiles check ([c8de0d0](https://github.com/limenet/laravel-baseline/commit/c8de0d08da1b5b76dc593bbacaaf0f066e6d0736))

### Bug Fixes

* complete an incomplete .editorconfig instead of replacing it ([66cd4cd](https://github.com/limenet/laravel-baseline/commit/66cd4cd2d2b9be013b7fa52c4157cbd8fad848e4))
* **js:** write YAML back in the layout the file already has ([b62244b](https://github.com/limenet/laravel-baseline/commit/b62244b351aa65dddf593243a7551890ee98ed6f))
* keep the existing indent when rewriting JSON files ([7f0a50d](https://github.com/limenet/laravel-baseline/commit/7f0a50d4d239b1abd372024ef7db5f5c3b7f743c))
* **php:** edit trivy.yaml and mutagen.yml in place instead of re-dumping ([a0ecd06](https://github.com/limenet/laravel-baseline/commit/a0ecd069bd3709e8cef2a5d4a9f3b2dc30cc9239))
* **php:** tell agents to switch Node with nvm before npm ([1395242](https://github.com/limenet/laravel-baseline/commit/1395242dbab48f4a51d866c60ef97b152a6750a2))
* **skill:** prefer Trivy ignores over npm overrides ([e23c42a](https://github.com/limenet/laravel-baseline/commit/e23c42ad59eb5924eff66d0280513ab30dc865fb))
* **skill:** settle release questions before waiting on CI, watch the tag pipeline ([a77358f](https://github.com/limenet/laravel-baseline/commit/a77358f08e31d85b9390b326a2f051181a0ca616))
* **skill:** stop telling updating-dependencies to bump Biome's $schema ([843cf22](https://github.com/limenet/laravel-baseline/commit/843cf22f7669da46cd4c7b1abf357cb1c09e67e5))

## [2.15.1](https://github.com/limenet/laravel-baseline/compare/v2.15.0...v2.15.1) (2026-10-02)

### Bug Fixes

* **php:** never wipe .gitlab-ci.yml when adding the security job ([9aa3c44](https://github.com/limenet/laravel-baseline/commit/9aa3c448634036a42dcbee6ec57d914c7567b03f))

## [2.15.0](https://github.com/limenet/laravel-baseline/compare/v2.14.0...v2.15.0) (2026-10-02)

### Features

* **policy:** add biomeIgnoresCiArtifacts check ([e68cea2](https://github.com/limenet/laravel-baseline/commit/e68cea24a095ae166518e5538fe956913d85d0fa))

## [2.14.0](https://github.com/limenet/laravel-baseline/compare/v2.13.0...v2.14.0) (2026-10-02)

### Features

* **php:** add doesNotUsePhpCsFixer check ([b40d2f2](https://github.com/limenet/laravel-baseline/commit/b40d2f21b379d43a2c26e941f4e153659c7516a4))
* **php:** add phpstanCoversAllPhpFiles check ([f0713c2](https://github.com/limenet/laravel-baseline/commit/f0713c28f52914d30d9464f352691e0ce2382014))
* **php:** add rectorCoversAllPhpFiles check ([83e4a36](https://github.com/limenet/laravel-baseline/commit/83e4a36f8fe7880676ad40bf315e158aad3528c8))
* **php:** add releaseItBumpsWordpressThemeVersion check ([a853701](https://github.com/limenet/laravel-baseline/commit/a8537016447f9b44eca116fd6ba6d77e37a2a156))
* **php:** add standalone vendor/bin/baseline runner ([16a5c3a](https://github.com/limenet/laravel-baseline/commit/16a5c3a0bc47b6054272412ab39a817c0b7697c5))
* **php:** add usesPhpstanWordpress check ([1849019](https://github.com/limenet/laravel-baseline/commit/1849019b4bc0044cb64d60dcf28077612ddda609))
* **php:** add wordpressThemeVersionMatchesComposer check ([1802d91](https://github.com/limenet/laravel-baseline/commit/1802d9109d0d565c44112d8f53896ac676d9fc1b))
* **php:** install and sync skills for standalone projects ([fc53680](https://github.com/limenet/laravel-baseline/commit/fc536809ec4947fddb05345f29a121dabbaeba1f))
* **php:** profile-aware behaviour for generic checks ([a7ec01c](https://github.com/limenet/laravel-baseline/commit/a7ec01c900774a3e8d2a380f26e2e6b7d8924d53))
* **php:** require the standalone runner as a dev dependency ([4a395bc](https://github.com/limenet/laravel-baseline/commit/4a395bcdf61f06f82eb059c39c259e5b1d8b8e10))

### Bug Fixes

* **php:** address review findings in the standalone checks ([dd9ae29](https://github.com/limenet/laravel-baseline/commit/dd9ae291fb585cfb591fa8ee4235e0e0580ea077))

## [2.13.0](https://github.com/limenet/laravel-baseline/compare/v2.12.2...v2.13.0) (2026-10-01)

### Features

* **skill:** add ignoring-trivy-findings and prune expired ignores when updating dependencies ([a73b017](https://github.com/limenet/laravel-baseline/commit/a73b0171cddb96881b933503ff86d146239fa898))
* **skill:** wait for green CI and support non-conventional commits in creating-a-release ([f72c6ba](https://github.com/limenet/laravel-baseline/commit/f72c6bae1f417b1962420a794a4d9f5b76ee73da))

### Bug Fixes

* bump package.json ranges in the updating-dependencies skill ([ffac8f9](https://github.com/limenet/laravel-baseline/commit/ffac8f9c54fb320f163b2e821256093c8951d51c))
* **php:** raise rector floor to 2.5.8 for PHPStan 2.2 compatibility ([cf7de73](https://github.com/limenet/laravel-baseline/commit/cf7de736b906eebf4bbb75a803d022faa1aad8d9))
* **php:** record the followsModernLaravelIdioms run at the end of the auditing-laravel-idioms skill ([7996220](https://github.com/limenet/laravel-baseline/commit/79962202e0a4a245fd589f0d8ab034897e242e20))

## [2.12.2](https://github.com/limenet/laravel-baseline/compare/v2.12.1...v2.12.2) (2026-09-26)

### Bug Fixes

* **js:** install and update the packaged skills on check --fix ([0b856f1](https://github.com/limenet/laravel-baseline/commit/0b856f12225be78fbe03feb6f81017c3e7d764d4))
* record the updatesDependencies run at the end of the updating-dependencies skill ([ea41842](https://github.com/limenet/laravel-baseline/commit/ea41842f726cc2d848ccaa420be168865904510d))

## [2.12.1](https://github.com/limenet/laravel-baseline/compare/v2.12.0...v2.12.1) (2026-09-26)

### Bug Fixes

* **js:** only require tsc in ci-lint when the project has TypeScript ([ee57359](https://github.com/limenet/laravel-baseline/commit/ee57359985cb3ff58bad69093ed763d4ed817fd8))

## [2.12.0](https://github.com/limenet/laravel-baseline/compare/v2.11.0...v2.12.0) (2026-09-26)

### Features

* **js:** exempt @limenet-ch/baseline from the npm install cooldown ([74e160a](https://github.com/limenet/laravel-baseline/commit/74e160a1712135e95b1aad91cc19ff1d00e0cb31))

### Bug Fixes

* **js:** require the installed linter in isCiLintComplete ([4b59f99](https://github.com/limenet/laravel-baseline/commit/4b59f99570ce55882bea6552a660189d8b510b31))

## [2.11.0](https://github.com/limenet/laravel-baseline/compare/v2.10.0...v2.11.0) (2026-09-01)

### Features

* **php:** skip MigrateToSimplifiedAttributeRector ([4c741a8](https://github.com/limenet/laravel-baseline/commit/4c741a8a80fafc02a66fc3af4751cd2e7f35705c))

## [2.10.0](https://github.com/limenet/laravel-baseline/compare/v2.9.0...v2.10.0) (2026-08-28)

### Features

* add doesNotExcludeUnknownChecks check ([9cea579](https://github.com/limenet/laravel-baseline/commit/9cea579d771a69e60dc16c32180474fa25a7977a))
* **php:** add phpstanParsesModelCastsMethod check ([4d6daa4](https://github.com/limenet/laravel-baseline/commit/4d6daa43830b2dc670f367ab044aa6417fa60a13))
* **php:** replace hasRectorConfigWithSetProviders with doesNotUseRectorSetProviders ([6454f0d](https://github.com/limenet/laravel-baseline/commit/6454f0d444cd4bcffe7af019920cb237b963de5d))

### Bug Fixes

* **php:** make ciSetsNodeVersion an npm-only check ([85541a0](https://github.com/limenet/laravel-baseline/commit/85541a06c7e6e215f33a06236f5acc346d584b03))

## [2.9.0](https://github.com/limenet/laravel-baseline/compare/v2.8.1...v2.9.0) (2026-08-28)

### Features

* add the ciSetsNodeVersion check to both runners ([95d409e](https://github.com/limenet/laravel-baseline/commit/95d409e94183e01a4cc519f0d6b6336d65c53f88))
* add the doesNotUseBothBaselineRunners check to both runners ([2728f5a](https://github.com/limenet/laravel-baseline/commit/2728f5a296ef93d2629d6f30cb68ed4c99ed27fb))
* audit whenFilledEnum in followsModernLaravelIdioms ([09a1c48](https://github.com/limenet/laravel-baseline/commit/09a1c4800e875e9e476eb9918c9283edf6891c15)), references [laravel/framework#60486](https://github.com/laravel/framework/issues/60486)
* install the portable skills into JS projects with `baseline install-skills` ([89d6bc0](https://github.com/limenet/laravel-baseline/commit/89d6bc07d8684aee0978061acef43311c3173975))
* **php:** add asksBeforeDestructiveDbCommandsInClaudeSettings check ([07603bc](https://github.com/limenet/laravel-baseline/commit/07603bc64b5097ada1dafe0697c82998cef64e47))
* **policy:** add the biomeUsesLocalSchema check to both runners ([a87e90b](https://github.com/limenet/laravel-baseline/commit/a87e90b9d56f968f35213f1df7e7850fc99d43a9))
* port hasTrivyConfig to the npm runner ([138c3c9](https://github.com/limenet/laravel-baseline/commit/138c3c9cda08d78b40a8aa45dbbe526fd5ac95fb))
* port the remaining shared checks and the CI siblings to the npm runner ([73c1f95](https://github.com/limenet/laravel-baseline/commit/73c1f95e056943685f1b11545d23e0f50dcc8b7e))
* scaffold the @limenet-ch/baseline npm runner ([a3474ac](https://github.com/limenet/laravel-baseline/commit/a3474ac3e6a21f08d6a59877a9f7ef783c55c4d8))
* split nodeVersionMatchesDdev into nodeVersion and ddevNodeVersionIsAuto ([d0f2380](https://github.com/limenet/laravel-baseline/commit/d0f2380464f4bea98939ee6f859817d6bbe337bd))

### Bug Fixes

* **js:** stop --fix writing over what it could not read ([6d649a9](https://github.com/limenet/laravel-baseline/commit/6d649a91718140f68f46e77659cf665ce64234ac))
* **php:** keep setYamlMappingScalar out of a nested mapping ([4e0d7f0](https://github.com/limenet/laravel-baseline/commit/4e0d7f065949574585eebb21a28f746b4b058a41))
* **php:** stop --fix writing a duplicate YAML mapping key ([e03579a](https://github.com/limenet/laravel-baseline/commit/e03579a838920c44f1f51ded1749030ed26568ea))

## [2.8.1](https://github.com/limenet/laravel-baseline/compare/v2.8.0...v2.8.1) (2026-08-21)

### Bug Fixes

* allow the test CI job to extend .test_db ([4e2a0d3](https://github.com/limenet/laravel-baseline/commit/4e2a0d3d34662ede26361226082c9a6865781dfd))

## [2.8.0](https://github.com/limenet/laravel-baseline/compare/v2.7.0...v2.8.0) (2026-08-19)

### Features

* add the gitignoresLspFiles check ([94a175f](https://github.com/limenet/laravel-baseline/commit/94a175f2ba9fd2126e0080ddedbf93808f5b730a))

## [2.7.0](https://github.com/limenet/laravel-baseline/compare/v2.6.0...v2.7.0) (2026-08-16)

### Features

* add cacheAllowsPulseSerializableClasses check ([12bd353](https://github.com/limenet/laravel-baseline/commit/12bd3533133255f80de3fb93ec14a873e25feb56)), references [laravel/pulse#505](https://github.com/laravel/pulse/issues/505)

### Bug Fixes

* **boost:** note that npm runs on the host, outside DDEV ([edf9e02](https://github.com/limenet/laravel-baseline/commit/edf9e02c06f6f97d4833bd21384f64158ba9a124))
* default to Node 24 instead of 26 in nodeVersionMatchesDdev ([5b41a8d](https://github.com/limenet/laravel-baseline/commit/5b41a8ddb1595bca37f4083847ef8adf482ae176))
* require at least Node 24 in nodeVersionMatchesDdev ([27dd95b](https://github.com/limenet/laravel-baseline/commit/27dd95bc8bd25b85a0b547cda9125a9a945c4bbf))

## [2.6.0](https://github.com/limenet/laravel-baseline/compare/v2.5.0...v2.6.0) (2026-08-05)

### Features

* enforce pkg.include-dev-deps in trivy.yaml ([d3a9dab](https://github.com/limenet/laravel-baseline/commit/d3a9dab2292bb5028bdc78ad8c65c528bd36fbfa))

## [2.5.0](https://github.com/limenet/laravel-baseline/compare/v2.4.4...v2.5.0) (2026-08-05)

### Features

* add hardensNpmSupplyChain check ([4ae8498](https://github.com/limenet/laravel-baseline/commit/4ae84987ceaabb43f0b495f236c57edd8aa6afc7))

## [2.4.4](https://github.com/limenet/laravel-baseline/compare/v2.4.3...v2.4.4) (2026-08-03)

### Bug Fixes

* insert new .ddev/config.yaml keys before trailing comment block ([94ed42a](https://github.com/limenet/laravel-baseline/commit/94ed42ab97105dfe65aaf8ad6a4f7bcd8dffb56e))

## [2.4.3](https://github.com/limenet/laravel-baseline/compare/v2.4.2...v2.4.3) (2026-08-03)

### Bug Fixes

* also remove .github/skills in doesNotHaveCopilotOrJunieAgentFiles check ([ef86f6a](https://github.com/limenet/laravel-baseline/commit/ef86f6ab89dd1729a062997e3cbcd618c8055435))

## [2.4.2](https://github.com/limenet/laravel-baseline/compare/v2.4.1...v2.4.2) (2026-08-03)

### Bug Fixes

* add doesNotHaveCopilotOrJunieAgentFiles check ([67bbf44](https://github.com/limenet/laravel-baseline/commit/67bbf44927665a01ad76fbc122d9ee194a404b2e))

## [2.4.1](https://github.com/limenet/laravel-baseline/compare/v2.4.0...v2.4.1) (2026-08-03)

### Bug Fixes

* preserve comments and formatting when writing .ddev/config.yaml ([5c51e94](https://github.com/limenet/laravel-baseline/commit/5c51e9409cbe3046452c08f12088e7e423e08bc7))
* require only claude_code agent in usesLaravelBoost check ([8deab14](https://github.com/limenet/laravel-baseline/commit/8deab14cfd0443f39034ca394f95f5a52cacd6ce))

## [2.4.0](https://github.com/limenet/laravel-baseline/compare/v2.3.2...v2.4.0) (2026-08-03)

### Features

* add nodeVersionMatchesDdev check ([41f19c9](https://github.com/limenet/laravel-baseline/commit/41f19c96d368f450343f9402dee486056e78fe3c))
* add updatesDependencies periodic check and updating-dependencies skill ([87cbeb6](https://github.com/limenet/laravel-baseline/commit/87cbeb6c5d3594fd5115d938fc30b810df3095ca))
* add usesPestPhpstanPlugin, usesPestRectorPlugin and hasRectorConfigWithPestSet checks ([1592596](https://github.com/limenet/laravel-baseline/commit/15925969633e49ce42f7e741b40bfa63fdd14526))
* replace usesPhpInsights with doesNotUsePhpInsights check ([1c16e1c](https://github.com/limenet/laravel-baseline/commit/1c16e1c7f29307fbe290ba2dfb0f44e369296b3c))

### Bug Fixes

* restore php 8.3 / laravel 12 CI legs after Pest v5 bump ([d7921f5](https://github.com/limenet/laravel-baseline/commit/d7921f58e37ab8273f13cd25d5f9406b50cecda0))
* sync biome.json $schema when updating dependencies ([68b29b3](https://github.com/limenet/laravel-baseline/commit/68b29b39f41e38eadf55ef9bafce68a721c108a4))

## [2.3.2](https://github.com/limenet/laravel-baseline/compare/v2.3.1...v2.3.2) (2026-07-06)

### Bug Fixes

* insert ide-helper:models script between generate and meta only when missing ([c706180](https://github.com/limenet/laravel-baseline/commit/c706180d5c6910a896716d128b5411862e9e35ad))

## [2.3.1](https://github.com/limenet/laravel-baseline/compare/v2.3.0...v2.3.1) (2026-07-05)

### Bug Fixes

* check ide-helper:models script and gitignore generated files in usesIdeHelpers ([4e78bd6](https://github.com/limenet/laravel-baseline/commit/4e78bd67e528759f92356d572196cd1f0efed9f6))

## [2.3.0](https://github.com/limenet/laravel-baseline/compare/v2.2.0...v2.3.0) (2026-06-30)

### Features

* remove logsAsJson check ([efc48a5](https://github.com/limenet/laravel-baseline/commit/efc48a58a4b083edb69c5907db0a16e034ca6d24))

### Bug Fixes

* use ddev artisan in runnable check messages ([ba627de](https://github.com/limenet/laravel-baseline/commit/ba627dec93c38ad08728800b00e26e82f027e14d))

## [2.2.0](https://github.com/limenet/laravel-baseline/compare/v2.1.5...v2.2.0) (2026-06-30)

### Features

* add doesNotPinOldMailTemplate check ([e888a32](https://github.com/limenet/laravel-baseline/commit/e888a320029771feda5800041faf91b89b9b4d95))
* add followsModernLaravelIdioms periodic check with audit skill ([5ccc729](https://github.com/limenet/laravel-baseline/commit/5ccc729079c701f08f731b497ec5e667f522bd8c))
* add logsAsJson check ([4aa9686](https://github.com/limenet/laravel-baseline/commit/4aa96860b21499ebddf740af669cca14dc44a5b6))
* add usesReadableEncryptedEnvFile check ([0b3adb4](https://github.com/limenet/laravel-baseline/commit/0b3adb47cf237acaeac772a60a6d6c041a7fca45))

## [2.1.5](https://github.com/limenet/laravel-baseline/compare/v2.1.4...v2.1.5) (2026-06-29)

## [2.1.4](https://github.com/limenet/laravel-baseline/compare/v2.1.3...v2.1.4) (2026-06-20)

### Bug Fixes

* **boost:** discourage conventional commits and command chaining in core guideline ([2faa8bd](https://github.com/limenet/laravel-baseline/commit/2faa8bdc236530f441f4bdcad8c9efb70769102d))

## [2.1.3](https://github.com/limenet/laravel-baseline/compare/v2.1.2...v2.1.3) (2026-06-20)

### Bug Fixes

* **boost:** remove conventional commits section from core guideline ([e901b09](https://github.com/limenet/laravel-baseline/commit/e901b093c373196f9faf70b4d7b43e57b3043d51))

## [2.1.2](https://github.com/limenet/laravel-baseline/compare/v2.1.1...v2.1.2) (2026-06-20)

### Bug Fixes

* **boost:** remove repo-specific release details from skill ([b7eeaa9](https://github.com/limenet/laravel-baseline/commit/b7eeaa9815cce8c4fd8b6c229618ebceea7b78b5))
* **doesNotHaveGuidelinesScript:** detect and remove stale post-update-cmd entry ([d0bc4b7](https://github.com/limenet/laravel-baseline/commit/d0bc4b73065d549e44153fef9a7adf9c7ecc25e0))
* **usesPhpInsights:** auto-fix disable-security-check via AST rewrite ([11be4b6](https://github.com/limenet/laravel-baseline/commit/11be4b63327852de8e54d8440fde049ee85bdee2))

## [2.1.1](https://github.com/limenet/laravel-baseline/compare/v2.1.0...v2.1.1) (2026-06-20)

### Bug Fixes

* **usesPhpInsights:** enforce disable-security-check in insights config ([45006f4](https://github.com/limenet/laravel-baseline/commit/45006f4f350df822ee2196ac4d743398ff44d9dd))

## [2.1.0](https://github.com/limenet/laravel-baseline/compare/v2.0.13...v2.1.0) (2026-06-19)

### What's Changed

* Add check `UsesSpatieHealthCacheCheckCacheStoreCheck` ensuring Spatie Health's `CacheCheck` is pinned to the `health-checks` store via `->driver('health-checks')` (the cache-store base class now supports a configurable method name).
* Ship AI-facing knowledge through Laravel Boost's native `resources/boost/` mechanism: an always-on dev-loop guideline (ci-lint, Pest, DDEV-first workflow) and an on-demand `creating-a-release` skill.
* Remove the `HasGuidelinesUpdateScriptCheck` check and the `limenet:laravel-baseline:guidelines` command, now superseded by Boost discovery.
* Allow the `code-review` skill (`Skill(code-review)` and `Skill(code-review:*)`) without a permission prompt in `AllowsToolingInClaudeSettingsCheck`.
* Raise the `laravel/framework` dev constraint to `^13.15.0`.

## [2.0.13](https://github.com/limenet/laravel-baseline/compare/v2.0.12...v2.0.13) (2026-06-07)

### What's Changed

* Add check `AllowsToolingInClaudeSettingsCheck` that fixes `.claude/settings.json` to allow read-only/dev-loop `ddev artisan`, `composer`, and `npm` commands without a permission prompt.
* Add check `DeniesEnvReadsInClaudeSettingsCheck` that denies reading `.env` and every encrypted environment's `.env.{env}` (while keeping `.env.example` readable) to keep Claude away from secrets.
* Add check `RunsCiLintHookInClaudeSettingsCheck` requiring a `Stop` hook that runs `ddev composer run ci-lint`.
* Introduce shared `AbstractClaudeSettingsCheck` base class for reading, merging, and writing `.claude/settings.json`.

## [2.0.12](https://github.com/limenet/laravel-baseline/compare/v2.0.11...v2.0.12) (2026-06-03)

### What's Changed

* Add check `UpdatesDdevAddonsCheck` that fails when any DDEV add-on (per `.ddev/addon-metadata/*/manifest.yaml`) was installed more than 3 months ago, prompting a `ddev add-on get` refresh.
* Bump dev dependencies (`larastan`, `laravel/framework`, `pestphp/pest`, `spatie/laravel-health`).

## [2.0.11](https://github.com/limenet/laravel-baseline/compare/v2.0.10...v2.0.11) (2026-05-28)

### What's Changed

* Extend `HasTrivyConfigCheck` to forbid a `severity` key in `trivy.yaml` (and remove it on `--fix`), deferring to Trivy's default severity behavior.

## [2.0.10](https://github.com/limenet/laravel-baseline/compare/v2.0.9...v2.0.10) (2026-05-28)

### What's Changed

* Rework `HasTrivyConfigCheck` to enforce a fuller `trivy.yaml`: `ignorefile`, `cache.dir`, `scan.disable-telemetry`, `disable-vex-notice`, `dependency-tree`, `scan.skip-files`, `scan.skip-dirs`, and `scan.scanners` (`misconfig`, `secret`, `vuln`), plus a `.gitignore` entry for the Trivy cache directory.

## [2.0.9](https://github.com/limenet/laravel-baseline/compare/v2.0.8...v2.0.9) (2026-05-27)

### What's Changed

* Add check `UsesSpatieHealthScheduleCheckHeartbeatCheck` requiring Spatie Health's `ScheduleCheck` to call `heartbeatMaxAgeInMinutes(2)` in `AppServiceProvider`, with `--fix` appending the call automatically.

## [2.0.8](https://github.com/limenet/laravel-baseline/compare/v2.0.7...v2.0.8) (2026-05-22)

### What's Changed

* Extend the health-check cache-store checks to also validate the store's `path` points at `storage_path(...)` and that a protective `.gitignore` (`*` / `!.gitignore`) exists at that path in `config/cache.php`.

## [2.0.7](https://github.com/limenet/laravel-baseline/compare/v2.0.6...v2.0.7) (2026-05-22)

### What's Changed

* Fix `UsesSpatieHealthQueueCheckHorizonQueuesCheck` to also collect queue names from Horizon's `defaults` supervisor block, not just environment-specific supervisors.

## [2.0.6](https://github.com/limenet/laravel-baseline/compare/v2.0.5...v2.0.6) (2026-05-17)

### What's Changed

* Add check `HasEditorconfigCheck` validating (and fixing) a project `.editorconfig`.
* Add check `LaravelBoostMcpUsesDdevCheck` ensuring the Laravel Boost MCP server is invoked through DDEV.
* Replace the Claude "Laravel Simplifier" enforcement with `DoesNotHaveLaravelSimplifierInClaudeSettingsCheck` and rename the skills check to `HasClaudeSettingsWithLaravelSkillsCheck`.
* Invert the periodic-baseline-on-update check into `DoesNotCallPeriodicBaselineOnUpdateCheck` (replacing the redundant `CallsPeriodicBaselineCheck`).
* Make several fixable checks write files only when a change is actually needed.

## [2.0.5](https://github.com/limenet/laravel-baseline/compare/v2.0.4...v2.0.5) (2026-05-14)

### What's Changed

* Make `--fix` re-verify with a dry `check()` first and only run `fix()` when there's an actual error, reporting a "(fixed)" status accurately.
* Improve the health-check cache-store and Horizon-queue checks for real-world integration scenarios.

## [2.0.4](https://github.com/limenet/laravel-baseline/compare/v2.0.3...v2.0.4) (2026-05-14)

### What's Changed

* Add health-check coverage checks: `UsesSpatieHealthQueueCheckCacheStoreCheck`, `UsesSpatieHealthQueueCheckHorizonQueuesCheck`, and `UsesSpatieHealthScheduleCheckCacheStoreCheck`, backed by new AST visitors.
* Require `QueueCheck`, `DatabaseConnectionCountCheck` (and the `doctrine/dbal` package) in the Spatie Health core-checks set.

## [2.0.3](https://github.com/limenet/laravel-baseline/compare/v2.0.2...v2.0.3) (2026-05-13)

### What's Changed

* Add `PhpFileWriter` to preserve original PHP formatting when fixable checks rewrite source files, refactoring the Rector, service-provider, and health-check base classes onto it.
* Fix namespaces and `use` placements in the Rector config checks.

## [2.0.2](https://github.com/limenet/laravel-baseline/compare/v2.0.1...v2.0.2) (2026-05-13)

### What's Changed

* Restore the `--fix` flag on `limenet:laravel-baseline:check`, which auto-applies safe fixes for `FixableInterface` checks, skips inapplicable periodic checks, and marks fixed items with a `🔧 (fixed)` indicator.

## [2.0.1](https://github.com/limenet/laravel-baseline/compare/v2.0.0...v2.0.1) (2026-05-13)

### What's Changed

* Remove the obsolete `LaravelBaselineCommand` class and rename its test file to `CheckCommandTest` following the v2.0.0 command rename. Internal cleanup only.

## [2.0.0](https://github.com/limenet/laravel-baseline/compare/1.3.6...v2.0.0) (2026-05-10)

### What's Changed

* Rename the main command from `limenet:laravel-baseline` to `limenet:laravel-baseline:check` and update the recommended `post-update-cmd` to `@php artisan limenet:laravel-baseline:check --fix` (breaking change).
* Add a `--fix` auto-fix system via the new `FixableInterface` / `AbstractFixableCheck`, where `check()` runs as a dry-run of `fix()`; many existing checks (Rector config, health checks, CI scripts, DDEV, Trivy, etc.) gained automatic remediation, fully or partially.
* Add periodic checks: `AbstractPeriodicCheck`, `PeriodicCheckInterface`, the `limenet:laravel-baseline:periodic` command, `PeriodicStateManager`, plus `CallsPeriodicBaselineCheck` (verifies the periodic command runs post-update) and `RunsBoostUpdateCheck` (prompts to run `boost:update --discover`).
* Add `ModelShouldBeStrictCheck` and `FormRequestFailOnUnknownFieldsCheck` (Laravel 13.6+), enforcing `Model::shouldBeStrict()` and `FormRequest::failOnUnknownFields()` calls in `AppServiceProvider` and rejecting a literal `false` argument.
* Add `DoesNotUseSpatiePasskeysWithFortifyCheck`, which fails if `spatie/laravel-passkeys` is installed alongside `laravel/fortify`, and a `HasClaudeSettingsWithLaravelSimplifierCheck` rule requiring `"laravel@laravel": true` in `.claude/settings.json` enabled plugins.
* Add the `hasRectorConfigWithConfiguredRules()` check (requires `withConfiguredRule()` for `RouteActionCallableRector` and `WhereToWhereLikeRector`) and bump dev dependencies (`laravel/framework` to `^13.8.0`, `pestphp/pest` to `^4.7.0`).

## [1.3.6](https://github.com/limenet/laravel-baseline/compare/1.3.5...1.3.6) (2026-05-03)

### What's Changed

* Expand the Rector config checks: `hasRectorConfigWithRules()` now requires `MinutesToSecondsInCacheRector` and `UseForwardsCallsTraitRector`, `hasRectorConfigWithSets()` validates the full Laravel set list, and `hasRectorConfigWithSkip()` now validates six always-required skipped rules plus conditional ones (`TablePropertyToTableAttributeRector` on Laravel 13+, `ServerVariableToRequestFacadeRector` when `server.php` exists).
* Add the `hasRectorConfigWithConfiguredRules()` check requiring `withConfiguredRule()` calls for `RouteActionCallableRector` and `WhereToWhereLikeRector`.

## [1.3.5](https://github.com/limenet/laravel-baseline/compare/1.3.4...1.3.5) (2026-05-03)

### What's Changed

* Remove the `usesSpatieHealthScheduleCheckConfiguration()` check (`UsesSpatieHealthScheduleCheckConfigurationCheck`) and its `heartbeatMaxAgeInMinutes` validation.

## [1.3.4](https://github.com/limenet/laravel-baseline/compare/1.3.3...1.3.4) (2026-05-03)

### What's Changed

* Add `HasTrivyConfigCheck`, validating a Trivy security-scan configuration including a required `scan.skip-dirs` list (`.ddev`, `node_modules`, `storage/logs`, `vendor`).
* Extract a shared `AbstractCiJobCheck` base class for CI-job-related checks.

## [1.3.3](https://github.com/limenet/laravel-baseline/compare/1.3.2...1.3.3) (2026-05-01)

### What's Changed

* Add `UsesSpatieHealthScheduleCheckConfigurationCheck` to reduce false positives by parsing the `AppServiceProvider` AST for the health `ScheduleCheck` configuration.

## [1.3.2](https://github.com/limenet/laravel-baseline/compare/1.3.1...1.3.2) (2026-04-22)

### What's Changed

* Remove the duplicate static `ReleaseAgeCheck` baseline check, leaving release-age validation to the registered Spatie Health check.

## [1.3.1](https://github.com/limenet/laravel-baseline/compare/1.3.0...1.3.1) (2026-04-22)

### What's Changed

* Rework release-age validation: replace the standalone baseline check with a `Spatie\Health` `ReleaseAgeCheck` (ok < 6 weeks, warning < 3 months, fail otherwise) and add `usesSpatieHealthHasReleaseAgeCheck()` to enforce it is registered in `Health::checks()`.

## [1.3.0](https://github.com/limenet/laravel-baseline/compare/1.2.25...1.3.0) (2026-04-22)

### What's Changed

* Split the monolithic `HasCompleteRectorConfigurationCheck` into ten focused checks (`hasRectorConfigWithComposerBased()`, `withPreparedSets()`, `withImportNames()`, `withPhpSets()`, `withAttributesSets()`, `withSetProviders()`, `withRules()`, `withSets()`, `withPaths()`, `withSkip()`) sharing a new `AbstractHasRectorConfigCheck` base.
* Split the monolithic Spatie Health check into `usesSpatieHealthSetup()`, `usesSpatieHealthHasCoreChecks()`, `usesSpatieHealthHasLaravelVersionCheck()`, and `usesSpatieHealthHasPhpVersionCheck()` via a shared `AbstractUsesSpatieHealthChecksCheck` base.
* Add a `releaseAge()` check warning when `composer.json` is older than 6 weeks and failing past 3 months.
* Drop Laravel Boost v1 support: `UsesLaravelBoostCheck` now only validates Boost v2 configuration, removing the v1 code path.
* Gate the Rector `withSkip([TablePropertyToTableAttributeRector])` requirement to Laravel 13+ only, and bump `dependabot/fetch-metadata` 3.0.0 to 3.1.0 plus dev-library updates.

## [1.2.25](https://github.com/limenet/laravel-baseline/compare/1.2.24...1.2.25) (2026-04-17)

### What's Changed

* Teach the health-checks AST visitor to resolve check classes used inside ternary expressions, preventing false negatives when health checks are registered conditionally.

## [1.2.24](https://github.com/limenet/laravel-baseline/compare/1.2.23...1.2.24) (2026-04-17)

### What's Changed

* Enable the previously commented-out Rector `withSkip` requirement, now enforcing `TablePropertyToTableAttributeRector` is skipped in the Rector config.

## [1.2.23](https://github.com/limenet/laravel-baseline/compare/1.2.22...1.2.23) (2026-04-01)

### What's Changed

* Allow `symfony/finder` and `symfony/yaml` 8.x alongside 7.4 in `composer.json`.
* Bump CI dependencies via dependabot (`dependabot/fetch-metadata`, `codecov/codecov-action`).

## [1.2.22](https://github.com/limenet/laravel-baseline/compare/1.2.21...1.2.22) (2026-03-26)

### What's Changed

* Fix health-check detection to follow chained method calls in `config/health.php` (e.g. `CpuLoadCheck::new()->failWhenLoadIsHigherInThePast...()`) by walking the method-call chain in `HealthChecksStaticCallVisitor`, so fluently configured checks are now correctly recognized.

## [1.2.21](https://github.com/limenet/laravel-baseline/compare/1.2.20...1.2.21) (2026-03-23)

### What's Changed

* Add `IsInstalledAsRegularDependencyCheck` ensuring `limenet/laravel-baseline` is listed under `require` (not `require-dev`) in `composer.json`.

## [1.2.20](https://github.com/limenet/laravel-baseline/compare/1.2.19...1.2.20) (2026-03-22)

### What's Changed

* Replace string matching with AST parsing for `config/health.php` validation via the new `HealthConfigVisitor`, verifying the `JsonFileHealthResultStore` uses the `s3_health` disk and `health.json` path and that notifications are disabled, plus the `s3_health` filesystem disk.

## [1.2.19](https://github.com/limenet/laravel-baseline/compare/1.2.18...1.2.19) (2026-03-21)

### What's Changed

* Add `PhpVersionCheck` and `LaravelVersionCheck` Spatie health checks that report supported/recommended versions (PHP 8.4+ and Laravel 12+ pass, 8.3/11 warn, older fail), and require both to be registered in `Health::checks()`.
* Parse `app/Providers/AppServiceProvider.php` via AST (`HealthChecksStaticCallVisitor`) instead of string matching to detect registered health checks.

## [1.2.18](https://github.com/limenet/laravel-baseline/compare/1.2.17...1.2.18) (2026-03-18)

### What's Changed

* Require a scheduled `horizon:snapshot` command (in addition to the existing `horizon:terminate` post-deploy script) in `UsesLaravelHorizonCheck`.
* Allow Laravel 13 and add it to the test matrix.

## [1.2.17](https://github.com/limenet/laravel-baseline/compare/1.2.16...1.2.17) (2026-03-16)

### What's Changed

* Require health notifications to be disabled (`'enabled' => false`) in `config/health.php` as part of `UsesSpatieHealthCheck`.

## [1.2.16](https://github.com/limenet/laravel-baseline/compare/1.2.15...1.2.16) (2026-03-12)

### What's Changed

* Rewrite the docblock-removal Rector rules to strip only the matching lines from a docblock and preserve remaining PHPDoc, instead of deleting the whole comment.

## [1.2.15](https://github.com/limenet/laravel-baseline/compare/1.2.14...1.2.15) (2026-03-11)

### What's Changed

* Make `UsesSpatieHealthCheck` and `UsesSpatieBackupCheck` mandatory: a missing `spatie/laravel-health`, `spatie/cpu-load-health-check`, or `spatie/laravel-backup` package now fails (`FAIL`) with an actionable comment instead of merely warning.

## [1.2.14](https://github.com/limenet/laravel-baseline/compare/1.2.13...1.2.14) (2026-03-07)

### What's Changed

* Add backup config validations (guarded behind `spatie/laravel-backup` `^10`): require `backup.database_dump_file_timestamp_format` to be `'Y-m-d-H-i-s'` and `backup.source.files.exclude` to include `base_path('.git')`, `base_path('vendor')`, `base_path('node_modules')`, and `storage_path('framework')`.

## [1.2.13](https://github.com/limenet/laravel-baseline/compare/1.2.12...1.2.13) (2026-03-07)

### What's Changed

* Add a `verify_backup` validation requiring `verify_backup` to be `true` in `config/backup.php`, applied only when `spatie/laravel-backup` `^10` is installed.
* Expand `UsesSpatieHealthCheck` to validate the full setup: scheduled `health:check` and `health:schedule-check-heartbeat` commands, registered `Health::checks()`, the `s3_health` disk, and the `JsonFileHealthResultStore` configuration.

## [1.2.12](https://github.com/limenet/laravel-baseline/compare/1.2.11...1.2.12) (2026-03-05)

### What's Changed

* Fix the `remove-default-docblocks` Rector config to register rules via `$config->rules()` so the set works correctly, and add `config` to the PHPStan analysis paths.

## [1.2.11](https://github.com/limenet/laravel-baseline/compare/1.2.10...1.2.11) (2026-03-01)

### What's Changed

* Add a packaged Rector rule set (`LaravelBaselineSetList`) that strips default doc blocks from generated classes — factories, form requests, jobs, listeners, mailables, migrations, notifications, observers, policies, and seeders.
* Update `HasCompleteRectorConfigurationCheck` to require the new `LaravelBaselineSetList` set via `withSets(...)` instead of listing `RemoveMigrationDocBlocksRector` directly in `withRules(...)`.

## [1.2.10](https://github.com/limenet/laravel-baseline/compare/v1.2.9...1.2.10) (2026-02-27)

### What's Changed

* Raise the minimum PHP requirement to `^8.3` and drop Laravel 11 support (now requires `illuminate/contracts` / `laravel/framework` `^12`).
* Bump minimum versions of runtime and dev dependencies (`nikic/php-parser`, `phpstan/phpstan`, `spatie/laravel-package-tools`, `symfony/finder`, `symfony/yaml`, `larastan/larastan`, `pestphp/pest`, and others) and simplify the test matrix.

## [1.2.9](https://github.com/limenet/laravel-baseline/compare/v1.2.8...v1.2.9) (2026-02-27)

### What's Changed

* Add a `RemoveMigrationDocBlocksRector` Rector rule and require it in `HasCompleteRectorConfigurationCheck`, so projects strip the boilerplate doc blocks from generated migration classes.

## [1.2.8](https://github.com/limenet/laravel-baseline/compare/v1.2.7...v1.2.8) (2026-02-16)

### What's Changed

* Extend `UsesLaravelLangCheck` to also require a `./vendor/bin/pint --dirty` entry in the `post-update-cmd` scripts.

## [1.2.7](https://github.com/limenet/laravel-baseline/compare/v1.2.6...v1.2.7) (2026-02-16)

### What's Changed

* Add `UsesLaravelLangCheck`, which requires `laravel-lang/lang` as a dev dependency and a `php artisan lang:update` entry in the `post-update-cmd` scripts.

## [1.2.6](https://github.com/limenet/laravel-baseline/compare/v1.2.5...v1.2.6) (2026-02-12)

### What's Changed

* Add `DdevHasRedisAddonCheck`, which verifies the DDEV Redis add-on is installed and at least version `2.2.0` (read from `.ddev/addon-metadata/redis/manifest.yaml`).
* Make checks that read `.gitlab-ci.yml` (`HasCiJobsCheck`, `CallsSentryHookCheck`, `PhpVersionMatchesCiCheck`) fail gracefully instead of throwing when the file is missing or invalid.
* Expand test coverage across Adminer, backup, logging, and CI checks.

## [1.2.5](https://github.com/limenet/laravel-baseline/compare/v1.2.4...v1.2.5) (2026-02-06)

### What's Changed

* Add Laravel Boost v2 support to `UsesLaravelBoostCheck`: detect `laravel/boost ^2.0` and validate the new `boost.json` format (required `agents`, plus `guidelines: true` and `mcp: true`), while keeping the v1 validation path.
* Improve check command output readability with spacing and a hint showing how to exclude a check via the `baseline.excludes` config.

## [1.2.4](https://github.com/limenet/laravel-baseline/compare/v1.2.3...v1.2.4) (2026-02-02)

### What's Changed

* Add `DoesNotUseGreaterThanOrEqualConstraintsCheck`, which fails when any `require`/`require-dev` entry in `composer.json` uses a `>=` version constraint, recommending `^` instead.

## [1.2.3](https://github.com/limenet/laravel-baseline/compare/v1.2.2...v1.2.3) (2026-02-01)

### What's Changed

* Expand `HasDailyLoggingCheck` to accept more valid configurations: a direct `daily` channel, `env('LOG_CHANNEL', 'daily')`, or a `stack`/`env('LOG_CHANNEL', 'stack')` default whose stack channels include `daily`. The config is now parsed via an AST visitor to resolve `env()` calls.

## [1.2.2](https://github.com/limenet/laravel-baseline/compare/v1.2.1...v1.2.2) (2026-02-01)

### What's Changed

* Add `HasDailyLoggingCheck`, which requires `config/logging.php` to set the default log channel to `daily`.

## [1.2.1](https://github.com/limenet/laravel-baseline/compare/v1.2.0...v1.2.1) (2026-01-31)

### What's Changed

* Add `UsesLaravelAdminerCheck`, which (when `onecentlin/laravel-adminer` is installed) requires `wnx/laravel-tfa-confirmation` and validates the Adminer config and kernel middleware setup.
* Add `DoesNotUseHorizonWatcherCheck`, which fails if `spatie/laravel-horizon-watcher` is installed, since that functionality is now part of `laravel/horizon`.

## [1.2.0](https://github.com/limenet/laravel-baseline/compare/v1.1.12...v1.2.0) (2026-01-22)

### What's Changed

* Refactor the entire check suite from the monolithic `Checker` class to a one-class-per-check architecture under `src/Checks/Checks/`, with a `CheckRegistry`, `AbstractCheck` base, and per-check comment collection.
* Add `HasClaudeSettingsWithLaravelSimplifierCheck`, which validates that `.claude/settings.json` enables the `laravel-simplifier@laravel` plugin.
* Expand the Spatie backup validation (`UsesSpatieBackupCheck` / `BackupConfigValidator`) to check database dump configuration and resolve connection names through `env()` calls.

## [1.1.12](https://github.com/limenet/laravel-baseline/compare/v1.1.11...v1.1.12) (2026-01-16)

### What's Changed

* Validate that Spatie Backup's `backup.source.databases` matches the actual `default` connection parsed from `config/database.php` (instead of requiring a literal `config('database.default')` call), and fail with a clear message when `config/database.php` is missing.
* Accept either `env('APP_NAME', ...)` or `env('APP_URL', ...)` for `backup.name`, and require `monitor_backups[*].name` to use the same env variable and default as `backup.name`.

## [1.1.11](https://github.com/limenet/laravel-baseline/compare/v1.1.10...v1.1.11) (2026-01-16)

### What's Changed

* Revert the previous release's requirement that `composer bump` also appear in `post-require-cmd`; `bumpsComposer()` again only checks `post-update-cmd`.

## [1.1.10](https://github.com/limenet/laravel-baseline/compare/v1.1.9...v1.1.10) (2026-01-16)

### What's Changed

* Require `composer bump` in the `post-require-cmd` composer script in addition to `post-update-cmd` for the `bumpsComposer()` check (reverted in v1.1.11).

## [1.1.9](https://github.com/limenet/laravel-baseline/compare/v1.1.8...v1.1.9) (2026-01-16)

### What's Changed

* Add comprehensive Spatie Backup config validation via a new `src/Backup/` parser (`BackupConfigValidator`/`BackupConfigVisitor`) covering backup name, monitor names, disks, file source settings, database source, mail notifications, and cleanup retention settings.
* Lower the expected cleanup retention values to `keep_all_backups_for_days=7` and `keep_daily_backups_for_days=16`.

## [1.1.8](https://github.com/limenet/laravel-baseline/compare/v1.1.7...v1.1.8) (2026-01-14)

### What's Changed

* Add `phpstanLevelAtLeastEight()` check requiring `phpstan.neon` to set `parameters.level` to at least 8 (or `max`).
* Fail the DDEV mutagen check when `.ddev/.gitignore` ignores itself (lists `/.gitignore` or `.gitignore`).
* Update CI tooling: bump PHPStan-checking and codecov configuration, plus `actions/checkout` 5→6 and `dependabot/fetch-metadata` 2.4.0→2.5.0.

## [1.1.7](https://github.com/limenet/laravel-baseline/compare/v1.1.6...v1.1.7) (2026-01-06)

### What's Changed

* Fail the DDEV mutagen check when `.ddev/.gitignore` still contains the `#ddev-generated` marker, prompting it to be removed so the file is tracked.

## [1.1.6](https://github.com/limenet/laravel-baseline/compare/v1.1.5...v1.1.6) (2026-01-06)

### What's Changed

* Fail the DDEV mutagen check when `.ddev/mutagen/mutagen.yml` contains the `#ddev-generated` marker, so it is not silently overwritten by DDEV.

## [1.1.5](https://github.com/limenet/laravel-baseline/compare/v1.1.4...v1.1.5) (2026-01-06)

### What's Changed

* Extend the DDEV mutagen check to fail when `.ddev/.gitignore` ignores `mutagen/mutagen.yml`, ensuring the config stays tracked in git.

## [1.1.4](https://github.com/limenet/laravel-baseline/compare/v1.1.3...v1.1.4) (2026-01-06)

### What's Changed

* Add `ddevMutagenIgnoresNodeModules()` check requiring `.ddev/mutagen/mutagen.yml` to list `/node_modules` under `sync.defaults.ignore.paths`.
* Add PHP 8.5 to the test matrix (excluding the PHP 8.5 + Laravel 11 combination) and run PHPStan CI on PHP 8.5.

## [1.1.3](https://github.com/limenet/laravel-baseline/compare/v1.1.2...v1.1.3) (2025-12-28)

### What's Changed

* Relax the GitLab CI `hasCiJobs()` check to allow extra keys (e.g. `before_script`, `variables`, `artifacts`) alongside `extends` in each job definition instead of requiring an exact match.

## [1.1.2](https://github.com/limenet/laravel-baseline/compare/v1.1.1...v1.1.2) (2025-12-09)

### What's Changed

* Stop requiring `FunctionLikeToFirstClassCallableRector` in the Rector `withSkip()` config since that rule has been deprecated.

## [1.1.1](https://github.com/limenet/laravel-baseline/compare/v1.1.0...v1.1.1) (2025-11-14)

### What's Changed

* Validate Laravel Boost configuration by requiring a `boost.json` with the `claude_code` and `phpstorm` agents and the `claude_code`, `phpstorm`, and `vscode` editors.

## [1.1.0](https://github.com/limenet/laravel-baseline/compare/v1.0.0...v1.1.0) (2025-11-14)

### What's Changed

* Add a Rector check (`RectorVisitorPaths`) that verifies `rector.php` calls `withPaths()` with the `app`, `database`, `routes`, and `tests` directories.
* Upgrade several previously-optional checks to hard failures: `usesLaravelBoost`, `usesLaravelPulse`, `usesPredis`, `usesLaravelHorizon`, and `usesRector` now `FAIL` instead of `WARN` when their packages are absent or misconfigured; `usesLaravelPennant` remains a warning.
* Refactor package-presence checks to use `checkComposerPackages` directly, removing the `checkPackagePresence` helper (internal cleanup, no behavior change).

## [1.0.0](https://github.com/limenet/laravel-baseline/compare/v0.2.12...v1.0.0) (2025-11-07)

### What's Changed

* Add AI-guidelines support: a new `limenet:laravel-baseline:guidelines` artisan command that publishes the package's `baseline-*.md` files into `.ai/guidelines`, plus a `hasGuidelinesUpdateScript` check requiring that command in `composer.json` `post-update-cmd`.
* Add a check enforcing that the `limenet:laravel-baseline:guidelines` script runs before `boost:update` in `post-update-cmd`.
* Change the `callsBaseline` check to require the full `limenet:laravel-baseline:check` command (previously matched the looser `limenet:laravel-baseline`).
* Modernize dev dependencies to Pest 4 (with Pest 3 back-compat) and raise minimum versions of Larastan, Laravel, Pint, and PHPStan tooling.
* Add CI test coverage reporting via pcov and a Codecov badge; expand the test suite for broader coverage (internal).

## [0.2.12](https://github.com/limenet/laravel-baseline/compare/v0.2.11...v0.2.12) (2025-10-31)

### What's Changed

* Add a `doesNotUseSail` check that fails if `laravel/sail` is installed or a `docker-compose.yml` exists in the project root.
* Improve Rector check error messages: each Rector visitor now produces a specific, actionable message describing the missing or incorrect `rector.php` call.

## [0.2.11](https://github.com/limenet/laravel-baseline/compare/v0.2.10...v0.2.11) (2025-10-31)

### What's Changed

* Strengthen the `usesLaravelBoost` check to also require a `boost:update` entry in `composer.json` `post-update-cmd`, failing if the script is missing.

## [0.2.10](https://github.com/limenet/laravel-baseline/compare/v0.2.9...v0.2.10) (2025-10-27)

### What's Changed

* Register the `hasNpmScripts` and `usesReleaseIt` checks in the command runner so they actually execute (they were defined but not wired in).

## [0.2.9](https://github.com/limenet/laravel-baseline/compare/v0.2.8...v0.2.9) (2025-10-27)

### What's Changed

* Add a `hasNpmScripts` check requiring `ci-lint` and `production` scripts in `package.json`.
* Add a `usesReleaseIt` check requiring `release-it` and `@release-it/bumper` dev dependencies, a `release` script, and a `.release-it.json` bumper config pointing at `composer.json`/`version`.
* Fold the Rector `ci-lint` script requirement into the `usesRector` check and remove it from `isCiLintComplete`.

## [0.2.8](https://github.com/limenet/laravel-baseline/compare/v0.2.7...v0.2.8) (2025-10-26)

### What's Changed

* Require `phpstan/extension-installer` (in addition to the deprecation- and strict-rules packages) in the `usesPhpstanExtensions` check.
* Move the PHP Insights `ci-lint` script requirements out of `isCiLintComplete` and into the `usesPhpInsights` check so the two are validated independently.

## [0.2.7](https://github.com/limenet/laravel-baseline/compare/v0.2.6...v0.2.7) (2025-10-24)

### What's Changed

* Add a `phpVersionMatchesCi` check ensuring the PHP version in `composer.json` matches `PHP_VERSION` in `.gitlab-ci.yml`.
* Add a `ddevHasPcovPackage` check verifying `.ddev/config.yaml` lists `php${DDEV_PHP_VERSION}-pcov` under `webimage_extra_packages`.
* Refactor the checker internals and improve several error messages (no behavior change).

## [0.2.6](https://github.com/limenet/laravel-baseline/compare/v0.2.5...v0.2.6) (2025-10-23)

### What's Changed

* Require a `withAttributesSets()` call in the Rector configuration check.

## [0.2.5](https://github.com/limenet/laravel-baseline/compare/v0.2.4...v0.2.5) (2025-10-22)

### What's Changed

* Require `rector.php` to skip `FunctionLikeToFirstClassCallableRector` via `withSkip()`.

## [0.2.4](https://github.com/limenet/laravel-baseline/compare/v0.2.3...v0.2.4) (2025-10-22)

### What's Changed

* Drop `strictBooleans` from the required Rector `withPreparedSets()` set.

## [0.2.3](https://github.com/limenet/laravel-baseline/compare/v0.2.2...v0.2.3) (2025-10-17)

### What's Changed

* Extend the Pulse and Telescope checks to verify `PULSE_ENABLED`/`TELESCOPE_ENABLED` are set to `false` in `phpunit.xml` (via a new `checkPhpunitEnvVar` helper).
* Add a coverage `<source>` configuration check requiring `phpunit.xml` to include `./app` with a `.php` suffix.
* Bump `stefanzweifel/git-auto-commit-action` from 6 to 7 in CI workflows.

## [0.2.2](https://github.com/limenet/laravel-baseline/compare/v0.2.1...v0.2.2) (2025-10-14)

### What's Changed

* Improve Rector check reporting: failures now emit a specific comment naming which visitor did not find the expected call (e.g. `withImportNames`/`withRules`), instead of failing silently.

## [0.2.1](https://github.com/limenet/laravel-baseline/compare/v0.2.0...v0.2.1) (2025-10-12)

### What's Changed

* Extend the Rector configuration check to require `->withImportNames(importShortClasses: false)` and `->withRules([AddGenericReturnTypeToRelationsRector::class])` in `rector.php`, enforcing generic return types on Eloquent relations.
* Add a new `RectorVisitorArrayArgument` visitor and teach `RectorVisitorNamedArgument` to assert negated (`false`) named arguments via a `!` prefix.

## [0.2.0](https://github.com/limenet/laravel-baseline/compare/v0.1.19...v0.2.0) (2025-09-28)

### What's Changed

* Drop support for Laravel 10; the package now requires `illuminate/contracts` `^11.0||^12.0` and `laravel/framework` `^11.0||^12.0`.
* Bump minimum dependency floors: `phpstan/phpstan` to `^2.1.8`, Pest and its plugins to `^3.0||^4.0`, and the PHPStan PHPUnit/deprecation rule packages to `^2.0`.
* Refactor all check logic out of `LaravelBaselineCommand` into a dedicated `Checker` service backed by a new test suite (`CheckerTest`), and simplify comment/error handling.
* Add PHPStan unit tests with fixtures for the `EnforceWithoutRelationsOnJobsRule` rule.
* Adopt `limenet/laravel-pint-config` for code style and add a `pint.json`.
* Harden CI: disable `fail-fast` and add a `prefer-lowest` stability matrix to catch minimum-version issues.

## [0.1.19](https://github.com/limenet/laravel-baseline/compare/v0.1.18...v0.1.19) (2025-09-23)

### What's Changed

* Add a `usesLaravelPulse` check that warns when `laravel/pulse` is absent and fails unless `pulse:trim` is scheduled.
* Extend the Telescope check to also require a scheduled `telescope:prune` command.
* Strengthen the Spatie Health and Backup checks to require their scheduled commands (`health:check` + `health:schedule-check-heartbeat`, and `backup:run` + `backup:clean`) rather than passing on package presence alone.
* Add a `hasScheduleEntry` helper that inspects registered `Schedule` events.

## [0.1.18](https://github.com/limenet/laravel-baseline/compare/v0.1.17...v0.1.18) (2025-09-21)

### What's Changed

* Fix an undefined-array-key error in the GitLab CI job check by guarding missing job entries with a null coalesce.
* Relax the PHPInsights CI-lint matching to look for `insights ...` without requiring the `artisan`/`php artisan` prefix.

## [0.1.17](https://github.com/limenet/laravel-baseline/compare/v0.1.16...v0.1.17) (2025-09-21)

### What's Changed

* Move `laravel/framework` to `require-dev` and depend only on `illuminate/contracts` in production, reducing the package's runtime dependency footprint.

## [0.1.16](https://github.com/limenet/laravel-baseline/compare/v0.1.15...v0.1.16) (2025-09-12)

### What's Changed

* Update the CI-lint check to require Pint to run with `--parallel`.

## [0.1.15](https://github.com/limenet/laravel-baseline/compare/v0.1.14...v0.1.15) (2025-09-12)

### What's Changed

* Update the CI-lint check to require the `insights --summary` flag on the PHPInsights run.

## [0.1.14](https://github.com/limenet/laravel-baseline/compare/v0.1.13...v0.1.14) (2025-09-05)

### What's Changed

* Fix the Sentry release-hook check to safely handle a missing `release.extends` entry in `.gitlab-ci.yml` instead of erroring.

## [0.1.13](https://github.com/limenet/laravel-baseline/compare/v0.1.12...v0.1.13) (2025-09-05)

### What's Changed

* Add a PHPStan rule, `EnforceWithoutRelationsOnJobsRule`, that flags queued job (`ShouldQueue`) constructor parameters typed as Eloquent models unless they carry the `#[WithoutRelations]` attribute (class- or parameter-level).
* Allow Pest v4 by widening `pestphp/pest` and its arch/Laravel plugins to `^4.0`.

## [0.1.12](https://github.com/limenet/laravel-baseline/compare/v0.1.11...v0.1.12) (2025-09-05)

### What's Changed

* Fix the `phpunit.xml` APP_KEY check to read from `<php><env>` entries instead of `<php><server>`.

## [0.1.11](https://github.com/limenet/laravel-baseline/compare/v0.1.10...v0.1.11) (2025-09-05)

### What's Changed

* Add a `checkPhpunit` check validating `phpunit.xml`, requiring a Cobertura coverage report writing to `cobertura.xml` and a base64 `APP_KEY` env var.
* Add a `hasCiJobs` check requiring the `.gitlab-ci.yml` `build`, `php`, `js`, and `test` jobs to extend `.build`, `.lint_php`, `.lint_js`, and `.test` respectively.
* Add a `callsSentryHook` check that verifies a correctly configured Sentry release webhook in `.gitlab-ci.yml` when `sentry/sentry-laravel` is installed.
* Add a `usesPhpInsights` check (requires `nunomaduro/phpinsights`) and extend the CI-lint check to require the PHPInsights and CodeClimate report commands.
* Update package metadata/defaults (rename README, set a real description).

## [0.1.10](https://github.com/limenet/laravel-baseline/compare/v0.1.9...v0.1.10) (2025-08-23)

### What's Changed

* Adjust spacing/newlines in `LaravelBaselineCommand` output; no behavior change.

## [0.1.9](https://github.com/limenet/laravel-baseline/compare/v0.1.8...v0.1.9) (2025-08-23)

### What's Changed

* Improve non-verbose output of `limenet:laravel-baseline`: prints an explicit success message on pass and an error summary with a hint to run `-v`/`-vv` on failure.
* Gate the per-check "Rector check" diagnostic line in `AbstractRectorVisitor` behind very-verbose output, and fix the verbosity call to use `$this->command->getOutput()`.

## [0.1.8](https://github.com/limenet/laravel-baseline/compare/v0.1.7...v0.1.8) (2025-08-23)

### What's Changed

* Rework command output verbosity: the full per-check result list now shows only with `-v`, errors-only with `-q`, and the "Composer check"/"Composer script check" diagnostics only with `-vv`.
* Add `phpstan.neon` and `phpunit.xml` config files to the package.

## [0.1.7](https://github.com/limenet/laravel-baseline/compare/v0.1.6...v0.1.7) (2025-08-22)

### What's Changed

* Add an `excludes` config key in `config/baseline.php`: checks listed there are skipped and reported as excluded instead of run.

## [0.1.6](https://github.com/limenet/laravel-baseline/compare/v0.1.5...v0.1.6) (2025-08-22)

### What's Changed

* Lower the minimum PHP requirement from `^8.3` to `^8.2`.

## [0.1.5](https://github.com/limenet/laravel-baseline/compare/v0.1.4...v0.1.5) (2025-08-22)

### What's Changed

* Add the `callsBaseline` check, which fails unless `limenet:laravel-baseline` is wired into the `post-update-cmd` scripts.

## [0.1.4](https://github.com/limenet/laravel-baseline/compare/v0.1.3...v0.1.4) (2025-08-22)

### What's Changed

* Strengthen the `usesLimenetPintConfig` check to also require the `laravel-pint-config:publish` post-update script, not just the `limenet/laravel-pint-config` package.

## [0.1.3](https://github.com/limenet/laravel-baseline/compare/v0.1.2...v0.1.3) (2025-08-22)

### What's Changed

* Downgrade the `usesLaravelBoost` check from `FAIL` to `WARN` when `laravel/boost` is absent.

## [0.1.2](https://github.com/limenet/laravel-baseline/compare/v0.1.1...v0.1.2) (2025-08-22)

### What's Changed

* Fix the inverted `doesNotUseIgnition` check so it now correctly fails when `spatie/laravel-ignition` is installed and passes when it is absent.

## [0.1.1](https://github.com/limenet/laravel-baseline/compare/v0.1.0...v0.1.1) (2025-08-22)

### What's Changed

* Add the `bumpsComposer` check, which requires a `composer bump` entry in the `post-update-cmd` scripts.
* Add the `doesNotUseIgnition` check flagging the presence of `spatie/laravel-ignition`.
* Strengthen the `usesLaravelTelescope` check to also require the `telescope:publish` post-update script.
* Trim the `README.md`.

## [0.1.0](https://github.com/limenet/laravel-baseline/commits/v0.1.0) (2025-08-22)

### What's Changed

* Ship the initial package with the `limenet:laravel-baseline` command that runs a suite of convention checks against a Laravel project, each reporting `PASS`/`FAIL`/`WARN` with an icon, and exiting non-zero on any failure.
* Include the first set of checks covering Rector configuration, encrypted env file, CI lint completeness, maintained Laravel version, IDE helpers, Larastan, Laravel Boost, Horizon, Pennant, Telescope, `limenet/laravel-pint-config`, Pest, PHPStan extensions, Predis, Rector, and Spatie Backup/Health.
* Add Rector AST visitor helpers (`AbstractRectorVisitor`, `RectorVisitorClassFetch`, `RectorVisitorHasCall`, `RectorVisitorNamedArgument`) for parsing Rector config, plus the `CheckResult` enum, facade, service provider, and a publishable `config/baseline.php`.
