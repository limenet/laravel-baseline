<?php

namespace Limenet\LaravelBaseline\Checks;

use Limenet\LaravelBaseline\Checks\Checks\AllowsToolingInClaudeSettingsCheck;
use Limenet\LaravelBaseline\Checks\Checks\AsksBeforeDestructiveDbCommandsInClaudeSettingsCheck;
use Limenet\LaravelBaseline\Checks\Checks\BiomeFixesInCiLintCheck;
use Limenet\LaravelBaseline\Checks\Checks\BiomeIgnoresCiArtifactsCheck;
use Limenet\LaravelBaseline\Checks\Checks\BiomeIgnoresClaudeMdCheck;
use Limenet\LaravelBaseline\Checks\Checks\BiomeIgnoresClaudeSkillsCheck;
use Limenet\LaravelBaseline\Checks\Checks\BiomeIgnoresDdevCheck;
use Limenet\LaravelBaseline\Checks\Checks\BiomeIgnoresLaravelLangFilesCheck;
use Limenet\LaravelBaseline\Checks\Checks\BiomeUsesLocalSchemaCheck;
use Limenet\LaravelBaseline\Checks\Checks\BumpsComposerCheck;
use Limenet\LaravelBaseline\Checks\Checks\CacheAllowsPulseSerializableClassesCheck;
use Limenet\LaravelBaseline\Checks\Checks\CallsBaselineCheck;
use Limenet\LaravelBaseline\Checks\Checks\CallsSentryHookCheck;
use Limenet\LaravelBaseline\Checks\Checks\CheckPhpunitCheck;
use Limenet\LaravelBaseline\Checks\Checks\DdevHasPcovPackageCheck;
use Limenet\LaravelBaseline\Checks\Checks\DdevHasRedisAddonCheck;
use Limenet\LaravelBaseline\Checks\Checks\DdevMutagenIgnoresNodeModulesCheck;
use Limenet\LaravelBaseline\Checks\Checks\DdevNodeVersionIsAutoCheck;
use Limenet\LaravelBaseline\Checks\Checks\DeniesEnvReadsInClaudeSettingsCheck;
use Limenet\LaravelBaseline\Checks\Checks\DoesNotCallPeriodicBaselineOnUpdateCheck;
use Limenet\LaravelBaseline\Checks\Checks\DoesNotDuplicateRectorSetRulesCheck;
use Limenet\LaravelBaseline\Checks\Checks\DoesNotExcludeUnknownChecksCheck;
use Limenet\LaravelBaseline\Checks\Checks\DoesNotHaveCopilotOrJunieAgentFilesCheck;
use Limenet\LaravelBaseline\Checks\Checks\DoesNotHaveGuidelinesScriptCheck;
use Limenet\LaravelBaseline\Checks\Checks\DoesNotHaveLaravelSimplifierInClaudeSettingsCheck;
use Limenet\LaravelBaseline\Checks\Checks\DoesNotHaveObsoleteComposerConflictsCheck;
use Limenet\LaravelBaseline\Checks\Checks\DoesNotHaveObsoleteNpmOverridesCheck;
use Limenet\LaravelBaseline\Checks\Checks\DoesNotHaveStalePublishedAssetsCheck;
use Limenet\LaravelBaseline\Checks\Checks\DoesNotHaveStrayEnvFilesCheck;
use Limenet\LaravelBaseline\Checks\Checks\DoesNotPinOldMailTemplateCheck;
use Limenet\LaravelBaseline\Checks\Checks\DoesNotSkipDeprecatedRectorRulesCheck;
use Limenet\LaravelBaseline\Checks\Checks\DoesNotUseBothBaselineRunnersCheck;
use Limenet\LaravelBaseline\Checks\Checks\DoesNotUseDeprecatedRectorPreparedSetsCheck;
use Limenet\LaravelBaseline\Checks\Checks\DoesNotUseGreaterThanOrEqualConstraintsCheck;
use Limenet\LaravelBaseline\Checks\Checks\DoesNotUseHorizonWatcherCheck;
use Limenet\LaravelBaseline\Checks\Checks\DoesNotUseIgnitionCheck;
use Limenet\LaravelBaseline\Checks\Checks\DoesNotUseOnecentlinLaravelAdminerCheck;
use Limenet\LaravelBaseline\Checks\Checks\DoesNotUsePhpCsFixerCheck;
use Limenet\LaravelBaseline\Checks\Checks\DoesNotUsePhpInsightsCheck;
use Limenet\LaravelBaseline\Checks\Checks\DoesNotUseRectorSetProvidersCheck;
use Limenet\LaravelBaseline\Checks\Checks\DoesNotUseSailCheck;
use Limenet\LaravelBaseline\Checks\Checks\DoesNotUseSpatiePasskeysWithFortifyCheck;
use Limenet\LaravelBaseline\Checks\Checks\FollowsModernLaravelIdiomsCheck;
use Limenet\LaravelBaseline\Checks\Checks\FormRequestFailOnUnknownFieldsCheck;
use Limenet\LaravelBaseline\Checks\Checks\GitignoresLspFilesCheck;
use Limenet\LaravelBaseline\Checks\Checks\HardensNpmSupplyChainCheck;
use Limenet\LaravelBaseline\Checks\Checks\HasCiJobsCheck;
use Limenet\LaravelBaseline\Checks\Checks\HasClaudeSettingsWithLaravelSkillsCheck;
use Limenet\LaravelBaseline\Checks\Checks\HasDailyLoggingCheck;
use Limenet\LaravelBaseline\Checks\Checks\HasEditorconfigCheck;
use Limenet\LaravelBaseline\Checks\Checks\HasEncryptedEnvFileCheck;
use Limenet\LaravelBaseline\Checks\Checks\HasNpmScriptsCheck;
use Limenet\LaravelBaseline\Checks\Checks\HasRectorConfigWithAttributesSetsCheck;
use Limenet\LaravelBaseline\Checks\Checks\HasRectorConfigWithCacheCheck;
use Limenet\LaravelBaseline\Checks\Checks\HasRectorConfigWithComposerBasedCheck;
use Limenet\LaravelBaseline\Checks\Checks\HasRectorConfigWithConfiguredRulesCheck;
use Limenet\LaravelBaseline\Checks\Checks\HasRectorConfigWithImportNamesCheck;
use Limenet\LaravelBaseline\Checks\Checks\HasRectorConfigWithPathsCheck;
use Limenet\LaravelBaseline\Checks\Checks\HasRectorConfigWithPestSetCheck;
use Limenet\LaravelBaseline\Checks\Checks\HasRectorConfigWithPhpSetsCheck;
use Limenet\LaravelBaseline\Checks\Checks\HasRectorConfigWithPreparedSetsCheck;
use Limenet\LaravelBaseline\Checks\Checks\HasRectorConfigWithRulesCheck;
use Limenet\LaravelBaseline\Checks\Checks\HasRectorConfigWithSetsCheck;
use Limenet\LaravelBaseline\Checks\Checks\HasRectorConfigWithSkipCheck;
use Limenet\LaravelBaseline\Checks\Checks\HasTrivyConfigCheck;
use Limenet\LaravelBaseline\Checks\Checks\IsCiLintCompleteCheck;
use Limenet\LaravelBaseline\Checks\Checks\IsInstalledAsDevDependencyCheck;
use Limenet\LaravelBaseline\Checks\Checks\IsInstalledAsRegularDependencyCheck;
use Limenet\LaravelBaseline\Checks\Checks\IsLaravelVersionMaintainedCheck;
use Limenet\LaravelBaseline\Checks\Checks\LaravelBoostMcpUsesDdevCheck;
use Limenet\LaravelBaseline\Checks\Checks\ModelShouldBeStrictCheck;
use Limenet\LaravelBaseline\Checks\Checks\NodeVersionCheck;
use Limenet\LaravelBaseline\Checks\Checks\PhpstanCoversAllPhpFilesCheck;
use Limenet\LaravelBaseline\Checks\Checks\PhpstanHasTmpDirCheck;
use Limenet\LaravelBaseline\Checks\Checks\PhpstanLevelAtLeastEightCheck;
use Limenet\LaravelBaseline\Checks\Checks\PhpstanParsesModelCastsMethodCheck;
use Limenet\LaravelBaseline\Checks\Checks\PhpVersionMatchesCiCheck;
use Limenet\LaravelBaseline\Checks\Checks\PhpVersionMatchesDdevCheck;
use Limenet\LaravelBaseline\Checks\Checks\RectorCoversAllPhpFilesCheck;
use Limenet\LaravelBaseline\Checks\Checks\RelaxesZshOptionsInClaudeSettingsCheck;
use Limenet\LaravelBaseline\Checks\Checks\ReleaseItBumpsWordpressThemeVersionCheck;
use Limenet\LaravelBaseline\Checks\Checks\ReleaseItFormatsComposerJsonCheck;
use Limenet\LaravelBaseline\Checks\Checks\ReviewsComposerConflictsCheck;
use Limenet\LaravelBaseline\Checks\Checks\ReviewsNpmOverridesCheck;
use Limenet\LaravelBaseline\Checks\Checks\RunsBoostUpdateCheck;
use Limenet\LaravelBaseline\Checks\Checks\RunsCiLintHookInClaudeSettingsCheck;
use Limenet\LaravelBaseline\Checks\Checks\RunsNpmCiLintHookInClaudeSettingsCheck;
use Limenet\LaravelBaseline\Checks\Checks\SortsComposerJsonCheck;
use Limenet\LaravelBaseline\Checks\Checks\SortsPackageJsonCheck;
use Limenet\LaravelBaseline\Checks\Checks\UpdatesDdevAddonsCheck;
use Limenet\LaravelBaseline\Checks\Checks\UpdatesDependenciesCheck;
use Limenet\LaravelBaseline\Checks\Checks\UploadsSbomsCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesIdeHelpersCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesLarastanCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesLaravelAdminerCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesLaravelBoostCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesLaravelHorizonCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesLaravelLangCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesLaravelPennantCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesLaravelPulseCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesLaravelTelescopeCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesLimenetPintConfigCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesPestCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesPestPhpstanPluginCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesPestRectorPluginCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesPhpstanExtensionsCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesPhpstanWordpressCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesPredisCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesReadableEncryptedEnvFileCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesRectorCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesReleaseItCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesSpatieBackupCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesSpatieHealthCacheCheckCacheStoreCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesSpatieHealthHasCoreChecksCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesSpatieHealthHasLaravelVersionCheckCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesSpatieHealthHasPhpVersionCheckCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesSpatieHealthHasReleaseAgeCheckCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesSpatieHealthQueueCheckCacheStoreCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesSpatieHealthQueueCheckHorizonQueuesCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesSpatieHealthScheduleCheckCacheStoreCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesSpatieHealthScheduleCheckHeartbeatCheck;
use Limenet\LaravelBaseline\Checks\Checks\UsesSpatieHealthSetupCheck;
use Limenet\LaravelBaseline\Checks\Checks\ViteWatchIgnoresGeneratedDirectoriesCheck;
use Limenet\LaravelBaseline\Checks\Checks\WordpressThemeVersionMatchesComposerCheck;
use Limenet\LaravelBaseline\Project\Profile;
use Limenet\LaravelBaseline\Project\Project;

class CheckRegistry
{
    /** @var list<class-string<CheckInterface>> */
    private static array $checks = [
        AllowsToolingInClaudeSettingsCheck::class,
        AsksBeforeDestructiveDbCommandsInClaudeSettingsCheck::class,
        BiomeFixesInCiLintCheck::class,
        BiomeIgnoresCiArtifactsCheck::class,
        BiomeIgnoresClaudeMdCheck::class,
        BiomeIgnoresClaudeSkillsCheck::class,
        BiomeIgnoresDdevCheck::class,
        BiomeIgnoresLaravelLangFilesCheck::class,
        BiomeUsesLocalSchemaCheck::class,
        BumpsComposerCheck::class,
        CacheAllowsPulseSerializableClassesCheck::class,
        CallsBaselineCheck::class,
        CallsSentryHookCheck::class,
        CheckPhpunitCheck::class,
        DdevHasPcovPackageCheck::class,
        DdevHasRedisAddonCheck::class,
        DdevMutagenIgnoresNodeModulesCheck::class,
        DdevNodeVersionIsAutoCheck::class,
        DeniesEnvReadsInClaudeSettingsCheck::class,
        DoesNotCallPeriodicBaselineOnUpdateCheck::class,
        DoesNotDuplicateRectorSetRulesCheck::class,
        DoesNotExcludeUnknownChecksCheck::class,
        DoesNotHaveCopilotOrJunieAgentFilesCheck::class,
        DoesNotHaveGuidelinesScriptCheck::class,
        DoesNotHaveLaravelSimplifierInClaudeSettingsCheck::class,
        DoesNotHaveObsoleteComposerConflictsCheck::class,
        DoesNotHaveObsoleteNpmOverridesCheck::class,
        DoesNotHaveStalePublishedAssetsCheck::class,
        DoesNotHaveStrayEnvFilesCheck::class,
        DoesNotPinOldMailTemplateCheck::class,
        DoesNotSkipDeprecatedRectorRulesCheck::class,
        DoesNotUseBothBaselineRunnersCheck::class,
        DoesNotUseDeprecatedRectorPreparedSetsCheck::class,
        DoesNotUseGreaterThanOrEqualConstraintsCheck::class,
        DoesNotUseHorizonWatcherCheck::class,
        DoesNotUseIgnitionCheck::class,
        DoesNotUseOnecentlinLaravelAdminerCheck::class,
        DoesNotUsePhpCsFixerCheck::class,
        DoesNotUsePhpInsightsCheck::class,
        DoesNotUseRectorSetProvidersCheck::class,
        DoesNotUseSailCheck::class,
        DoesNotUseSpatiePasskeysWithFortifyCheck::class,
        FollowsModernLaravelIdiomsCheck::class,
        FormRequestFailOnUnknownFieldsCheck::class,
        GitignoresLspFilesCheck::class,
        HardensNpmSupplyChainCheck::class,
        HasCiJobsCheck::class,
        HasClaudeSettingsWithLaravelSkillsCheck::class,
        HasDailyLoggingCheck::class,
        HasEditorconfigCheck::class,
        HasEncryptedEnvFileCheck::class,
        HasNpmScriptsCheck::class,
        HasRectorConfigWithAttributesSetsCheck::class,
        HasRectorConfigWithCacheCheck::class,
        HasRectorConfigWithComposerBasedCheck::class,
        HasRectorConfigWithConfiguredRulesCheck::class,
        HasRectorConfigWithImportNamesCheck::class,
        HasRectorConfigWithPathsCheck::class,
        HasRectorConfigWithPestSetCheck::class,
        HasRectorConfigWithPhpSetsCheck::class,
        HasRectorConfigWithPreparedSetsCheck::class,
        HasRectorConfigWithRulesCheck::class,
        HasRectorConfigWithSetsCheck::class,
        HasRectorConfigWithSkipCheck::class,
        HasTrivyConfigCheck::class,
        IsCiLintCompleteCheck::class,
        IsInstalledAsDevDependencyCheck::class,
        IsInstalledAsRegularDependencyCheck::class,
        IsLaravelVersionMaintainedCheck::class,
        LaravelBoostMcpUsesDdevCheck::class,
        ModelShouldBeStrictCheck::class,
        NodeVersionCheck::class,
        PhpstanCoversAllPhpFilesCheck::class,
        PhpstanHasTmpDirCheck::class,
        PhpstanLevelAtLeastEightCheck::class,
        PhpstanParsesModelCastsMethodCheck::class,
        PhpVersionMatchesCiCheck::class,
        PhpVersionMatchesDdevCheck::class,
        RectorCoversAllPhpFilesCheck::class,
        RelaxesZshOptionsInClaudeSettingsCheck::class,
        ReleaseItBumpsWordpressThemeVersionCheck::class,
        ReleaseItFormatsComposerJsonCheck::class,
        ReviewsComposerConflictsCheck::class,
        ReviewsNpmOverridesCheck::class,
        RunsBoostUpdateCheck::class,
        RunsCiLintHookInClaudeSettingsCheck::class,
        RunsNpmCiLintHookInClaudeSettingsCheck::class,
        SortsComposerJsonCheck::class,
        SortsPackageJsonCheck::class,
        UpdatesDdevAddonsCheck::class,
        UpdatesDependenciesCheck::class,
        UploadsSbomsCheck::class,
        UsesIdeHelpersCheck::class,
        UsesLarastanCheck::class,
        UsesLaravelAdminerCheck::class,
        UsesLaravelBoostCheck::class,
        UsesLaravelHorizonCheck::class,
        UsesLaravelLangCheck::class,
        UsesLaravelPennantCheck::class,
        UsesLaravelPulseCheck::class,
        UsesLaravelTelescopeCheck::class,
        UsesLimenetPintConfigCheck::class,
        UsesPestCheck::class,
        UsesPestPhpstanPluginCheck::class,
        UsesPestRectorPluginCheck::class,
        UsesPhpstanExtensionsCheck::class,
        UsesPhpstanWordpressCheck::class,
        UsesPredisCheck::class,
        UsesReadableEncryptedEnvFileCheck::class,
        UsesRectorCheck::class,
        UsesReleaseItCheck::class,
        UsesSpatieBackupCheck::class,
        UsesSpatieHealthCacheCheckCacheStoreCheck::class,
        UsesSpatieHealthHasCoreChecksCheck::class,
        UsesSpatieHealthHasLaravelVersionCheckCheck::class,
        UsesSpatieHealthHasPhpVersionCheckCheck::class,
        UsesSpatieHealthHasReleaseAgeCheckCheck::class,
        UsesSpatieHealthQueueCheckCacheStoreCheck::class,
        UsesSpatieHealthQueueCheckHorizonQueuesCheck::class,
        UsesSpatieHealthScheduleCheckCacheStoreCheck::class,
        UsesSpatieHealthScheduleCheckHeartbeatCheck::class,
        UsesSpatieHealthSetupCheck::class,
        ViteWatchIgnoresGeneratedDirectoriesCheck::class,
        WordpressThemeVersionMatchesComposerCheck::class,
    ];

    /** @return list<class-string<CheckInterface>> */
    public static function all(): array
    {
        return self::$checks;
    }

    /**
     * The checks that apply to a profile.
     *
     * @return list<class-string<CheckInterface>>
     */
    public static function for(Profile $profile): array
    {
        return array_values(array_filter(
            self::$checks,
            static fn (string $class): bool => in_array($profile, $class::profiles(), true),
        ));
    }

    /**
     * Create instances of the checks that apply to the project's profile.
     *
     * @return list<CheckInterface>
     */
    public static function createAll(CommentCollector $collector, Project $project): array
    {
        return array_map(
            fn (string $class) => new $class($collector, $project),
            self::for($project->profile()),
        );
    }
}
