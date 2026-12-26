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

### SF-005: Project planning and task breakdown

> **Status: DRAFT.** Prepared by the AI agent. A human developer must review, correct and finalize it.

- **Date:** 2026-12-26
- **Team member:** *Pending, to be completed by the human developer*
- **AI tool and model:** Google Antigravity CLI, Gemini Helium (High)
- **Branch or pull request:** `feature/SF-005-project-planning` (based on `b4ed178`, no pull request yet)

**Goal**

Prepare a practical four-week development plan, GitHub issue-ready ticket backlog, GitHub Projects board structure, testing strategy, and provisional five-member collaboration plan for SprintFlow (Group 09), without modifying application code, migrations, dependencies, finalized requirements/database docs, or remote GitHub resources.

**Prompts**

These are summaries. *Pending: the human developer adds or links the full prompt texts.*

1. **`/plan`:** enter planning mode before making changes.
2. **`PROMPT-004 — Project Planning and Task Breakdown`:** verify the `SF-004` baseline on `feature/SF-005-project-planning`, review required project docs, and present an implementation plan covering tickets, milestones, dependencies, provisional workload/role rotation, testing strategy, deferred decisions, doc changes, and items requiring human approval.
3. **`PROMPT-004 — Implementation Plan Approval` (Checkpoint E):** formally approve `E-01`–`E-06`, authorize creating `docs/DEVELOPMENT-PLAN.md`, `docs/BACKLOG.md`, and updating `docs/AI-LOG.md`, and require full verification and final report.

**Approved Checkpoint E Decisions**

- **`E-01` (Ticket count):** Approved 21 new development tickets (`SF-006`–`SF-026`), 26 total including `SF-001`–`SF-005`; workload balanced by effort and dependencies.
- **`E-02` (Migration ordering):** Create `sprints` table in `SF-011` (Week 2) with minimal `Sprint` model, `SprintStatus` enum, and factory before `work_items`; keep sprint business logic and UI in `SF-016`–`SF-018` (Week 3).
- **`E-03` (Kanban board fallback):** `Lite` projects and `Standard`/`Formal` projects without an active sprint show all non-`Epic` project items; `Standard`/`Formal` with an active sprint show that sprint's non-`Epic` items; `Epics` stay backlog-only; WIP warnings match board scope; Attention Feed detects applicable project-wide warnings.
- **`E-04` (Alpine.js):** Install Alpine.js in `SF-013` only (not during `SF-005`).
- **`E-05` (Provisional team plan):** Official Group 09 members with Try Limhai preparing initial submission package; workload distribution and weekly role rotation are provisional; actual ticket `Assignee` and `Reviewer` values remain `Pending`; no invented skills, availability, GitHub usernames, or commitments.
- **`E-06` (Extension milestone):** Keep `SF-021` (Attention Feed) in Week 4 milestone, starting development in late Week 3 after `SF-014` and `SF-019` merge; preserve both extensions.

**Agent changes**

- Created `docs/DEVELOPMENT-PLAN.md` (322 lines): approved stack, Checkpoint E log, 4-week roadmap & official checkpoints, FK-ordered migration plan, Mermaid dependency DAG, critical path, parallel tracks, shared-file integration risks, provisional 5-member workload & weekly role rotation, GitHub Projects setup guide (documentation only), 32-scenario testing strategy + 7 MySQL 8.4 manual checks, collaboration workflow, and initial/final submission readiness checklists.
- Created `docs/BACKLOG.md` (648 lines): preserved `SF-001`–`SF-005`, 21 GitHub issue-ready tickets (`SF-006`–`SF-026`, all with `Assignee: Pending` and `Reviewer: Pending`), deferred decision mapping (`D-07`–`D-11`, `D-13`–`D-16`), and requirements traceability matrix.
- Added this draft `SF-005` session entry in `docs/AI-LOG.md`.
- Left application code, migrations, `composer.json`, `package.json`, `README.md`, `AGENTS.md`, `docs/PROJECT-PROPOSAL.md`, `docs/REQUIREMENTS.md`, `docs/DATABASE-DESIGN.md`, `docs/ERD.md`, and git history untouched. Did not install dependencies or create remote GitHub resources.

**Human corrections**

- None beyond formal Checkpoint E approval clarifying exact `E-03` board/WIP/Attention Feed scoping wording (noting `docs/DATABASE-DESIGN.md` §9 was written before `E-03` and developers must apply `E-03` during `SF-014`/`SF-015`/`SF-021`).

*Pending: human review of `docs/DEVELOPMENT-PLAN.md` and `docs/BACKLOG.md`, teammate PR review, and completion of human-only fields in this log entry.*

**Rejected changes**

None.

**Verification results**

| Check | Result |
|---|---|
| `git branch --show-current` | `feature/SF-005-project-planning` (based on `b4ed178`, `SF-004` PR #3) |
| `git status --short` (before `docs/AI-LOG.md` edit) | `?? docs/BACKLOG.md`, `?? docs/DEVELOPMENT-PLAN.md` |
| `git diff --stat` / `git diff --check` | Clean prior to `docs/AI-LOG.md` edit; re-checked after edit (see final report) |
| `php artisan test` | Passed: 2 tests, 2 assertions, 80 ms (in-memory SQLite; default Laravel example tests only) |
| `./vendor/bin/pint --test` | Passed |
| `git check-ignore .env` | `.env` (ignored) |
| `git ls-files .env` | Empty (not tracked) |
| Backlog & plan audit script | Passed: 5 foundation + 21 new = 26 unique IDs, 0 duplicates, 0 cycles, all dependencies valid & strictly ascending, 7 Small / 12 Medium / 2 Large = 37 pts, all 9 deferred decisions (`D-07`–`D-11`, `D-13`–`D-16`) mapped, all 5 Group 09 members present, 32 test scenarios, Latin-square role rotation (4 weeks × 5 roles, zero repeats), all new tickets have `Assignee: Pending` & `Reviewer: Pending` |
| Untracked doc whitespace & secret scan | `docs/DEVELOPMENT-PLAN.md` (322 lines) and `docs/BACKLOG.md` (648 lines): zero trailing whitespace, zero secret pattern hits |

**Remaining limitations**

- Documentation only: no application features, migrations, models, controllers, services, or frontend views exist yet.
- Actual `Assignee`/`Reviewer` assignments, GitHub usernames, and team agreement on the provisional workload and role rotation are pending.
- Remote GitHub Projects board, 4 milestones, 6 labels, and issues have not been created yet (deferred until human approval).
- `docs/DATABASE-DESIGN.md` §9 sample board/WIP queries predate `E-03` (active-sprint-only wording); `SF-014`/`SF-015`/`SF-021` must apply the approved `E-03` rule.
- Initial `python3 -c "..."` audit attempt hit zsh backtick expansion and failed before re-running cleanly via single-quoted heredoc.

### SF-004: Database design and ERD

> **Status: DRAFT.** Prepared by the AI agent. A human developer must review, correct and finalize it.

- **Date:** 2026-12-26
- **Team member:** *Pending, to be completed by the human developer*
- **AI tool and model:** Google Antigravity CLI, Gemini Helium (High)
- **Branch or pull request:** `feature/SF-004-database-design` (based on `cac9942`, no pull request yet)

**Goal**

Design a simple, beginner-friendly relational database schema and GitHub-renderable Mermaid ERD for SprintFlow based on the finalized `SF-003` requirements baseline, without writing migrations, models, controllers, services, or frontend code.

**Prompts**

These are summaries. *Pending: the human developer adds or links the full prompt texts.*

1. **`/plan`:** enter planning mode before making changes.
2. **`PROMPT-003 — Database Design and ERD`:** review project context and `SF-003` baseline, evaluate the proposed 8 business tables plus `notifications`, analyze `D-12`, `D-17`, sprint membership history, and sequential item keys, and produce an implementation plan waiting for human approval.
3. **`PROMPT-003 — Checkpoint D Implementation Approval`:** approve Option B (`sprint_items` completion snapshot), `D-12` (`C-02`), `D-17` (`C-03`), separate 1:1 `bug_details` (`C-04`), and minor schema confirmations (`C-05`), then generate `docs/DATABASE-DESIGN.md`, `docs/ERD.md`, minimal targeted updates to `docs/REQUIREMENTS.md`, and this draft log entry, followed by verification.
4. **`SF-004 — Team Information Update`:** record official Group 09 member list (Checkpoint A decision `A3`) without assigning roles/tickets or attributing prior AI sessions.

**Proposed Plan and Approved Checkpoint D Decisions**

- **`C-01` (Sprint membership history):** Approved Option B — 9 business tables including append-only `sprint_items` completion snapshots (`item_key_snapshot`, `title_snapshot`, `story_points_snapshot`, `status_at_completion`, `outcome`, nullable `moved_to_sprint_id`), captured atomically before unfinished items move.
- **`C-02` (`D-12` — Bug creation workflow):** Approved — all `Bug` items must be created via the Bug Report workflow atomically with `bug_details`; core 5 fields are `NOT NULL`.
- **`C-03` (`D-17` — Work item deletion):** Approved — work item deletion disabled in the initial application; `restrictOnDelete()` on referencing FKs; no `softDeletes()`. Planned sprint deletion and own time-entry deletion remain supported.
- **`C-04` (Bug details layout):** Approved — separate 1:1 `bug_details` table with unique `work_item_id`.
- **`C-05` (Minor schema confirmations):** Approved — store `projects.suggested_profile`; global `users.role` (no role column on `project_members`); `status_histories.from_status` `NOT NULL` with append-only `changed_at`; lock `projects.key` after first work item; minimal targeted `D-12`/`D-17` updates to `docs/REQUIREMENTS.md`.

**Agent changes**

- Created `docs/DATABASE-DESIGN.md` with design overview, final 9 business tables + `notifications` + retained infrastructure tables, complete data dictionary, 10 PHP backed enum definitions, DB vs. application integrity enforcement matrix, FK deletion summary, transaction/concurrency rules, MySQL 8.4 vs. SQLite notes, eager-loading/Attention Feed/Time Logging strategies, traceability, and Checkpoint D + deferred decisions.
- Created `docs/ERD.md` with a GitHub-compatible Mermaid `erDiagram` covering all 9 business entities and 19 foreign key relationships, relationship explanations, current sprint vs. snapshot note, and same-project enforcement note.
- Made minimal targeted updates to `docs/REQUIREMENTS.md` to record Checkpoint D (`C-01`–`C-04`, resolving `D-12` and `D-17`) without rewriting the baseline.
- Updated official Group 09 team information (Checkpoint A decision `A3`) in `docs/PROJECT-PROPOSAL.md`, `README.md`, and `docs/REQUIREMENTS.md` without assigning roles/tickets or modifying `docs/DATABASE-DESIGN.md` or `docs/ERD.md`.
- Added this draft `SF-004` session entry in `docs/AI-LOG.md`.
- Did not create or modify migrations, models, controllers, services, views, tests, dependencies, or git history.

**Human corrections**

- At Checkpoint D, the human approved the implementation plan with explicit safeguards for `C-01`–`C-05`, notably requiring `sprint_items` to snapshot `item_key`, `title`, `story_points`, and `status_at_completion` before moving unfinished items, and requesting targeted `D-12`/`D-17` updates in `docs/REQUIREMENTS.md`.

*Pending: human review of `docs/DATABASE-DESIGN.md`, `docs/ERD.md`, and `docs/REQUIREMENTS.md`, teammate PR review, and completion of human-only fields in this log entry.*

**Rejected changes**

- Option A (8 business tables without `sprint_items`) was rejected in favor of Option B (`C-01`) so completed sprint history remains accurate when unfinished items are reassigned.

**Verification results**

| Check | Result |
|---|---|
| `git branch --show-current` | `feature/SF-004-database-design` |
| `git status --short` | `M docs/AI-LOG.md`, `M docs/REQUIREMENTS.md`, `?? docs/DATABASE-DESIGN.md`, `?? docs/ERD.md` |
| `git diff --stat` (prior to filling this table) | `docs/AI-LOG.md` (+51), `docs/REQUIREMENTS.md` (+19/-13) |
| `git diff --check` | Passed (exit code 0, no whitespace/conflict issues) |
| `php artisan test` | Passed: 2 tests, 2 assertions, 87 ms (in-memory SQLite) |
| `./vendor/bin/pint --test` | Passed |
| `git check-ignore .env` | `.env` (ignored) |
| `git ls-files .env` | Empty (not tracked) |
| Untracked file inspection | `docs/DATABASE-DESIGN.md` (518 lines), `docs/ERD.md` (195 lines); no trailing whitespace or secret patterns found across all 4 doc files |
| Consistency audit | Passed: 9 business tables, 19 FK relationships, all PK/FK/nullability/defaults/enums/delete rules match across `DATABASE-DESIGN.md`, `ERD.md`, and `REQUIREMENTS.md` |
| Mermaid validation | `mmdc` and `mermaid-cli` not installed; manual syntax review passed, rendered GitHub preview remains pending |

**Remaining limitations**

- Documentation only: no migrations, models, controllers, services, or frontend code exist yet.
- Rendered Mermaid ERD preview on GitHub has not been checked yet (no local CLI validator installed).
- Deferred implementation details (`D-07`–`D-11`, `D-13`–`D-16`) remain open for their respective development tickets.
- MySQL 8.4 `lockForUpdate()` concurrency behavior cannot be verified by in-memory SQLite tests and must be manually verified against MySQL 8.4 during implementation.

### SF-003: Requirements analysis and finalization

> **Status: DRAFT.** Prepared by the AI agent. A human developer must review, correct and finalize it.

- **Date:** 2026-12-26
- **Team member:** *Pending, to be completed by the human developer*
- **AI tool and model:** Google Antigravity CLI, Gemini Helium (High)
- **Branch or pull request:** `feature/SF-003-requirements` (based on `e0aa3e7`, no pull request yet)

**Goal**

Create and finalize a concise, beginner-friendly `docs/REQUIREMENTS.md` baseline incorporating Checkpoints B (`OD-01`–`OD-14`) and C (`D-01`–`D-06`), preserving deferred details (`D-07`–`D-17`), auditing assignment coverage, and running technical verification without implementing code, migrations, ERD, or dependencies.

**Prompts**

These are summaries. *Pending: the human developer adds or links the full prompt texts.*

1. **`/plan`:** enter planning mode before making changes.
2. **`PROMPT-002 — Requirements Analysis`:** analyze assignment requirements and produce an implementation plan for `docs/REQUIREMENTS.md` covering Tasks 1–5, then wait for approval.
3. **Conditional plan approval:** verify `feature/SF-003-requirements` includes merged `SF-002` and required foundation files exist; stop and report if missing. Approve permission labels and `OD-01`–`OD-14`.
4. **Blocker resolved:** after `SF-002` PR #1 merged into `main` (`e0aa3e7`) and `feature/SF-003-requirements` was updated, re-read updated foundation files and generate `docs/REQUIREMENTS.md` plus this draft AI session log entry.
5. **`PROMPT-002.1 — Requirements Finalization` (Checkpoint B):** integrate the 14 owner-approved decisions (`OD-01`–`OD-14`), replace proposed permissions with the approved 14-row matrix, run assignment coverage audit, check doc consistency, list remaining minor details, and wait for plan approval.
6. **Finalization plan approval:** approve editing `docs/REQUIREMENTS.md`, adding a short Checkpoint B status note to `docs/PROJECT-PROPOSAL.md`, updating this `SF-003` draft entry, and leaving `README.md`, `AGENTS.md`, and `composer.json` unchanged.
7. **`PROMPT-002.2 — Requirements Baseline Finalization and Verification` (Checkpoint C):** integrate approved database-related decisions (`D-01`–`D-06`), mark `D-07`–`D-17` as deferred with DB-dependency checks, run full technical verification (`git`, `php artisan test`, `./vendor/bin/pint --test`, `.env` checks, untracked `REQUIREMENTS.md` inspection, secret scan), and finalize the documentation baseline for `PROMPT-003`.

**Agent changes**

- Created and finalized `docs/REQUIREMENTS.md` containing:
  - Approved technical and scope decisions (`Asia/Phnom_Penh` timezone, PHP 8.4 dev environment while keeping `composer.json` untouched).
  - Functional requirements `FR-01`–`FR-08` separating **Required (Assignment)**, **Approved (Checkpoint B: `OD-01`–`OD-14`)**, and **Approved (Checkpoint C: `D-01`–`D-06`)**, plus the Mermaid profile-suggestion flowchart.
  - Approved 14-row role-permission matrix (`OD-03`) cross-referenced with `D-02` time-entry ownership rules.
  - Technical requirements and team rules (16 items, including ≥ 25 automated tests, teammate PR reviews, 4-week schedule, and ≥ 3 actual AI session log entries per team member per week).
  - Updated acceptance criteria `AC-01`–`AC-08` reflecting Checkpoints B and C (`steps_to_reproduce` and optional `related_item_id` aligned with `D-06`; `D-01`–`D-05` reflected).
  - Scope boundaries excluding out-of-scope features.
  - Assignment coverage audit table (`A`–`G` plus process/submission rules), noting clearly that requirements are documented while application features are not yet implemented.
  - Traceable decisions logs: `OD-01`–`OD-14` (`Approved (Checkpoint B)`), `D-01`–`D-06` (`Approved (Checkpoint C)`), and `D-07`–`D-17` (`Deferred — resolve before relevant implementation`), flagging `D-12` as a database design dependency and `D-17` as a FK deletion check for `PROMPT-003`.
- Added a short 2-line Checkpoint B status note to `docs/PROJECT-PROPOSAL.md` linking to `docs/REQUIREMENTS.md` without rewriting the original proposal.
- Updated this draft `SF-003` entry in `docs/AI-LOG.md`.
- Left `AGENTS.md`, `README.md`, `composer.json`, application code, and migrations untouched. Did not install dependencies, create an ERD, or stage/commit/push/merge.

**Human corrections**

- During conditional approval of `PROMPT-002`, the human required verifying that `SF-002` was merged into `main` and present on `feature/SF-003-requirements` before writing `docs/REQUIREMENTS.md`. The initial check caught that `SF-002` (`e09c502`) was not in `main` or `HEAD`, so the agent stopped and reported the blocker. The human merged `SF-002` PR #1 (`e0aa3e7`) and updated `feature/SF-003-requirements`.
- At Checkpoint B (`PROMPT-002.1`), the human approved `OD-01`–`OD-14` and requested a brief status note in `docs/PROJECT-PROPOSAL.md` while keeping the original proposal intact.
- At Checkpoint C (`PROMPT-002.2`), the human approved `D-01`–`D-06` and instructed deferring `D-07`–`D-17`.

*Pending: final human review of `docs/REQUIREMENTS.md`, PR review by a teammate, and completion of human-only fields in this log entry.*

**Rejected changes**

*Pending confirmation by the human developer.* (No generated files were discarded; execution paused before file creation until the branch blocker was resolved.)

**Verification results**

| Check | Result |
|---|---|
| `git branch --show-current` | `feature/SF-003-requirements` |
| `git log --oneline -n 5` | Confirmed `e0aa3e7` (`Merge pull request #1 from Limhai12-OB/feature/SF-002-project-foundation`) at `HEAD`, `main`, and `origin/main` |
| Initial foundation file check (pre-merge) | Blocked: `compose.yaml` and `docs/PROJECT-PROPOSAL.md` missing; `AGENTS.md` and `README.md` still default boilerplate; stopped without editing files |
| Post-merge foundation file check | Passed: `AGENTS.md`, `README.md`, `compose.yaml`, `docs/PROJECT-PROPOSAL.md`, and `docs/AI-LOG.md` all present and updated |
| `git status --short` | `M docs/AI-LOG.md`, `M docs/PROJECT-PROPOSAL.md`, `?? docs/REQUIREMENTS.md` |
| `git diff --stat` (prior to this final log update) | `docs/AI-LOG.md` (+64 lines), `docs/PROJECT-PROPOSAL.md` (+2 lines) |
| `git diff --check` | Passed (exit code 0, no whitespace/conflict issues) |
| `php artisan test` | Passed: 2 tests, 2 assertions, 96 ms (in-memory SQLite) |
| `./vendor/bin/pint --test` | Passed |
| `git check-ignore .env` | `.env` (ignored) |
| `git ls-files .env` | Empty (not tracked) |
| `docs/REQUIREMENTS.md` inspection | 430 lines; no secret patterns found across `docs/REQUIREMENTS.md`, `docs/PROJECT-PROPOSAL.md`, and `docs/AI-LOG.md` |
| Assignment & doc consistency audit | Passed: no contradictions across `AGENTS.md`, `README.md`, `docs/PROJECT-PROPOSAL.md`, `docs/REQUIREMENTS.md`, and `docs/AI-LOG.md` |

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
