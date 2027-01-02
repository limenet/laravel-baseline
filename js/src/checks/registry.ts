import type { Project } from '../project.js'
import { AllowsToolingInClaudeSettingsCheck } from './allows-tooling-in-claude-settings-check.js'
import { BiomeFixesInCiLintCheck } from './biome-fixes-in-ci-lint-check.js'
import { BiomeIgnoresCiArtifactsCheck } from './biome-ignores-ci-artifacts-check.js'
import { BiomeIgnoresClaudeMdCheck } from './biome-ignores-claude-md-check.js'
import { BiomeIgnoresClaudeSkillsCheck } from './biome-ignores-claude-skills-check.js'
import { BiomeUsesLocalSchemaCheck } from './biome-uses-local-schema-check.js'
import { CallsBaselineCheck } from './calls-baseline-check.js'
import type { Check, CommentCollector } from './check.js'
import { CiSetsNodeVersionCheck } from './ci-sets-node-version-check.js'
import { DeniesEnvReadsInClaudeSettingsCheck } from './denies-env-reads-in-claude-settings-check.js'
import { DoesNotExcludeUnknownChecksCheck } from './does-not-exclude-unknown-checks-check.js'
import { DoesNotHaveCopilotOrJunieAgentFilesCheck } from './does-not-have-copilot-or-junie-agent-files-check.js'
import { DoesNotHaveObsoleteNpmOverridesCheck } from './does-not-have-obsolete-npm-overrides-check.js'
import { DoesNotUseBothBaselineRunnersCheck } from './does-not-use-both-baseline-runners-check.js'
import { HardensNpmSupplyChainCheck } from './hardens-npm-supply-chain-check.js'
import { HasCiJobsCheck } from './has-ci-jobs-check.js'
import { HasEditorconfigCheck } from './has-editorconfig-check.js'
import { HasNpmScriptsCheck } from './has-npm-scripts-check.js'
import { HasTrivyConfigCheck } from './has-trivy-config-check.js'
import { IsCiLintCompleteCheck } from './is-ci-lint-complete-check.js'
import { NodeVersionCheck } from './node-version-check.js'
import { RelaxesZshOptionsInClaudeSettingsCheck } from './relaxes-zsh-options-in-claude-settings-check.js'
import { ReviewsNpmOverridesCheck } from './reviews-npm-overrides-check.js'
import { RunsCiLintHookInClaudeSettingsCheck } from './runs-ci-lint-hook-in-claude-settings-check.js'
import { SortsPackageJsonCheck } from './sorts-package-json-check.js'
import { UpdatesDependenciesCheck } from './updates-dependencies-check.js'
import { UploadsSbomsCheck } from './uploads-sboms-check.js'
import { UsesReleaseItCheck } from './uses-release-it-check.js'
import { ViteWatchIgnoresGeneratedDirectoriesCheck } from './vite-watch-ignores-generated-directories-check.js'

type CheckConstructor = (new (
    project: Project,
    comments: CommentCollector,
) => Check) & { readonly checkName: string }

/**
 * Every check this runner knows about, in execution and display order.
 *
 * This is intentionally a subset of the PHP runner's registry: only the checks
 * that mean something in a project with no PHP and no DDEV are here. See the
 * README for the ported / not-ported table.
 *
 * Built on first call rather than at module scope: doesNotExcludeUnknownChecks
 * imports this module back to learn which names are real, and a top-level array
 * would capture that binding while it is still uninitialised — leaving a hole in
 * the registry whenever the check module is the one loaded first.
 */
function checks(): CheckConstructor[] {
    return [
        AllowsToolingInClaudeSettingsCheck,
        BiomeFixesInCiLintCheck,
        BiomeIgnoresCiArtifactsCheck,
        BiomeIgnoresClaudeMdCheck,
        BiomeIgnoresClaudeSkillsCheck,
        BiomeUsesLocalSchemaCheck,
        CallsBaselineCheck,
        CiSetsNodeVersionCheck,
        DeniesEnvReadsInClaudeSettingsCheck,
        DoesNotExcludeUnknownChecksCheck,
        DoesNotHaveCopilotOrJunieAgentFilesCheck,
        DoesNotHaveObsoleteNpmOverridesCheck,
        DoesNotUseBothBaselineRunnersCheck,
        HardensNpmSupplyChainCheck,
        HasCiJobsCheck,
        HasEditorconfigCheck,
        HasNpmScriptsCheck,
        HasTrivyConfigCheck,
        IsCiLintCompleteCheck,
        NodeVersionCheck,
        RelaxesZshOptionsInClaudeSettingsCheck,
        ReviewsNpmOverridesCheck,
        RunsCiLintHookInClaudeSettingsCheck,
        SortsPackageJsonCheck,
        UpdatesDependenciesCheck,
        UploadsSbomsCheck,
        UsesReleaseItCheck,
        ViteWatchIgnoresGeneratedDirectoriesCheck,
    ]
}

export function allChecks(): CheckConstructor[] {
    return checks()
}

export function checkNames(): string[] {
    return checks().map((check) => check.checkName)
}

export function findCheck(name: string): CheckConstructor | undefined {
    return checks().find((check) => check.checkName === name)
}

export function createChecks(project: Project, comments: CommentCollector): Check[] {
    return checks().map((Constructor) => new Constructor(project, comments))
}
