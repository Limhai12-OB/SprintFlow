# AI Session Log

A record of how AI tools were used on SprintFlow.

## Rules

- Add one entry per AI session, and work on one ticket per session.
- Record what actually happened, including mistakes. Do not invent or reconstruct details.
- The human who ran the session completes or confirms the entry.
- Write "None" if there were no corrections or rejected changes.
- Remove passwords, keys and personal information from prompts before pasting them.
- Add new entries under **Sessions**, newest first.

## Template

```markdown
### SF-000: Ticket title

- **Date:** YYYY-MM-DD
- **Team member:**
- **AI tool and model:**
- **Branch or pull request:**

**Goal**

What the session was meant to achieve.

**Prompt**

The actual prompt, or a link to it.

**Agent changes**

What the agent created or modified.

**Human corrections**

What a person changed or asked the agent to redo, and why.

**Rejected changes**

What was discarded, and why.

**Verification results**

Commands run and their actual results, including failures.
```

## Sessions

### SF-002: Project foundation and MySQL setup

> **Status: DRAFT.** Prepared by the AI agent. A human developer must review, correct and finalize it.

- **Date:** 2026-12-24
- **Team member:** *Pending, to be completed by the human developer*
- **AI tool and model:** Claude Code, Claude Opus 5.6
- **Branch or pull request:** `feature/SF-002-project-foundation` (no pull request yet)

**Goal**

Establish a reproducible development environment with MySQL and minimal project documentation, without implementing business features.

**Prompts**

These are summaries. *Pending: the human developer adds or links the full prompt texts.*

1. **PROMPT-001, Project Foundation and MySQL Setup:** inspect the repository, configure MySQL with Docker Compose, create `AGENTS.md` and minimal documentation, update the README and verify the environment. It required a plan and human approval before any changes.
2. **PROMPT-001.1, Foundation Corrections:** add a reproducible npm lock file, correct the project proposal, draft this log entry and repeat the verification.

**Decisions**

The agent asked two questions during planning. The human chose:

- **Skip Laravel Boost.** The default agent files asked for it to be installed, but the ticket ruled out unnecessary dependencies and required a custom `AGENTS.md`.
- **Keep in-memory SQLite for automated tests.** Tests stay fast, need no Docker and cannot touch development data. The trade-off is that they may miss MySQL-specific differences.

The human then approved the implementation plan.

**Agent changes**

- Created `compose.yaml`, `docs/PROJECT-PROPOSAL.md`, `docs/AI-LOG.md` and `docs/retrospectives/README.md`.
- Replaced the default contents of `AGENTS.md`, `CLAUDE.md` and `README.md`.
- Changed `.env.example` to MySQL with placeholder values, and updated the local, untracked `.env`.
- Started the MySQL container and ran the three default migrations.
- After PROMPT-001.1: generated `package-lock.json`, changed the README to use `npm ci`, corrected the proposal and drafted this entry.

**Human corrections**

PROMPT-001.1 conditionally accepted the first version and requested these corrections:

- Commit-ready npm lock file, because the first version had none.
- Proposal corrected, because it listed confirmed assignment requirements as pending team decisions. While fixing this, the agent also corrected its own misreading of "profile suggestions" as user profiles instead of project profiles.

*Pending: final human review, and any further corrections.*

**Rejected changes**

*Pending confirmation by the human developer.*

**Verification results**

Results from the final check on 2026-12-24:

| Check | Result |
|---|---|
| `php artisan --version` | Laravel 13.49.0 |
| `docker compose config --quiet` | Passed |
| `docker compose ps` | MySQL healthy, bound to `127.0.0.1:3306` |
| `php artisan db:show` | Connected to `sprintflow` on MySQL 8.4.13 |
| `php artisan migrate:status` | All 3 default migrations ran |
| `php artisan test` | 2 tests passed (in-memory SQLite) |
| `vendor/bin/pint --test` | Passed |
| `npm ci` | Passed, 0 vulnerabilities reported |
| `npm run build` | Passed, with an optional `fontaine` font package notice |
| Secret check | `.env` ignored and untracked; its password and key not found in repository files |
