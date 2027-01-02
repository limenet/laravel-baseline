import { mkdtempSync } from 'node:fs'
import { tmpdir } from 'node:os'
import { join } from 'node:path'
import { expect, it } from 'vitest'
import { CommentCollector } from '../src/checks/check.js'
import type { ClaudeSettings } from '../src/checks/claude-settings-check.js'
import { DeniesEnvReadsInClaudeSettingsCheck } from '../src/checks/denies-env-reads-in-claude-settings-check.js'
import { RelaxesZshOptionsInClaudeSettingsCheck } from '../src/checks/relaxes-zsh-options-in-claude-settings-check.js'
import { policy } from '../src/policy.js'
import { Project } from '../src/project.js'

function scratch(): Project {
    const project = Project.at(mkdtempSync(join(tmpdir(), 'baseline-claude-')))

    project.write('.env.staging.encrypted', 'ciphertext\n')
    project.writeJson('.claude/settings.json', { permissions: { deny: ['Read(./.env)'] } })

    return project
}

it('denies the environment behind an encrypted file exactly once', () => {
    const project = scratch()
    const check = new DeniesEnvReadsInClaudeSettingsCheck(project, new CommentCollector())

    // `baseline check --fix` runs the dry pass before the repair; both derive the
    // required list from the process-wide policy, so a derivation that mutated it
    // would write the environment twice.
    expect(check.check()).toBe('fail')
    expect(check.fix()).toBe('pass')

    expect(project.readJson<ClaudeSettings>('.claude/settings.json')?.permissions?.deny).toStrictEqual([
        'Read(./.env)',
        'Read(./.env.staging)',
    ])
})

it('adds the zsh options hook once, next to the existing hooks', () => {
    const project = scratch()
    const other = { matcher: 'startup', hooks: [{ type: 'command', command: 'echo hello' }] }
    const stop = { matcher: '', hooks: [{ type: 'command', command: 'npm run ci-lint' }] }
    project.writeJson('.claude/settings.json', { hooks: { SessionStart: [other], Stop: [stop] } })

    const command = policy().string('claude.zshOptionsHookCommand.shared')
    const comments = new CommentCollector()
    const check = new RelaxesZshOptionsInClaudeSettingsCheck(project, comments)

    expect(check.check()).toBe('fail')
    expect(comments.all()).toContain(
        `Claude settings: add a SessionStart hook running "${command}" to .claude/settings.json`,
    )
    expect(check.fix()).toBe('pass')
    expect(check.fix()).toBe('pass')

    expect(project.readJson<ClaudeSettings>('.claude/settings.json')?.hooks).toStrictEqual({
        SessionStart: [other, { matcher: '', hooks: [{ type: 'command', command }] }],
        Stop: [stop],
    })
})
