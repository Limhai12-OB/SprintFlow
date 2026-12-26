# SprintFlow Development Plan

- **Ticket:** `SF-005` (`PROMPT-004`)
- **Project:** SprintFlow — Group 09 (5 students, 4-week schedule)
- **Branch:** `feature/SF-005-project-planning` (based on `SF-004` baseline `b4ed178`)
- **Checkpoint:** E — Planning Approved (`E-01`–`E-06`)
- **Related documents:** [Project Backlog](BACKLOG.md), [Requirements Baseline](REQUIREMENTS.md), [Database Design](DATABASE-DESIGN.md), [ERD](ERD.md), [Project Proposal](PROJECT-PROPOSAL.md), [Contributor & AI Guidelines](../AGENTS.md), [AI Session Log](AI-LOG.md), [Retrospectives](retrospectives/README.md)
- **Scope:** Planning and documentation only. No application code, migrations, dependencies, or remote GitHub resources are modified here.

---

## 1. Approved Technical Stack & Architecture

SprintFlow remains a single beginner-friendly **Laravel 13** monolith:

- **Backend:** Laravel 13 on PHP 8.4, Eloquent ORM, PHP backed Enums, Laravel Form Requests, Laravel Policies, small `app/Services/` classes for business rules, Laravel database notifications.
- **Database:** MySQL 8.4 LTS via Docker Compose (9 business tables + Laravel `notifications` table + retained infrastructure tables).
- **Frontend:** Blade, Tailwind CSS, and **Alpine.js** (installed only in `SF-013`, per `E-04`).
- **Quality & Testing:** PHPUnit via `php artisan test` (in-memory SQLite), manual MySQL 8.4 integration verification, Laravel Pint (`vendor/bin/pint --test`).
- **Collaboration & AI:** GitHub, GitHub Projects, Google Antigravity CLI.

Timezone: **`Asia/Phnom_Penh`** (`OD-05`). Working days: Monday–Friday, excluding Saturdays and Sundays, no public holiday calendar.

---

## 2. Checkpoint E Decisions Log

Previously approved decisions from Checkpoints A–D (`OD-01`–`OD-14`, `D-01`–`D-06`, `D-12`/`C-02`, `D-17`/`C-03`, `C-01`, `C-04`, `C-05`) are preserved unchanged.

| ID | Topic | Approved Resolution (Checkpoint E) |
|---|---|---|
| `E-01` | Ticket count & workload | Approve **21 new development tickets (`SF-006`–`SF-026`)**, **26 total** including `SF-001`–`SF-005`. Balance team workload by complexity, effort, and dependencies rather than ticket count alone. |
| `E-02` | Migration ordering | Create the `sprints` table during **`SF-011`** (Week 2) with only the minimal `Sprint` model, `SprintStatus` enum, and factory so `work_items.sprint_id` declares its FK cleanly on creation. Keep sprint business logic and UI in **`SF-016`–`SF-018`** (Week 3). |
| `E-03` | Kanban board fallback & WIP/Feed scope | `Lite` projects and `Standard`/`Formal` projects **without** an active sprint display all non-`Epic` project work items on the board. `Standard`/`Formal` projects **with** an active sprint display that sprint's non-`Epic` items. `Epic` items stay backlog-only (`D-04`). **WIP warnings use the same scope as the displayed board.** The per-project Attention Feed detects applicable project-wide warnings. |
| `E-04` | Alpine.js installation | Install Alpine.js during **`SF-013`** (backlog drag-and-drop). Do **not** install it during `SF-005` or earlier. |
| `E-05` | Provisional team plan | Use official Group 09 membership with Try Limhai handling initial submission preparation. Workload distribution and weekly role rotation are **provisional**. All actual ticket `Assignee` and `Reviewer` values remain **`Pending`** until the team confirms. No invented skills, availability, GitHub usernames, or commitments. |
| `E-06` | Extension milestone | Retain **`SF-021` (Attention Feed)** in the **Week 4** milestone, planning to start development in late Week 3 once `SF-014` and `SF-019` merge. Preserve both extensions (`FR-07` Attention Feed, `FR-08` Time Logging) and satisfy all official checkpoints. |

> **Implementation note for `E-03`:** `docs/DATABASE-DESIGN.md` Section 9 was finalized before `E-03` and illustrates board/WIP queries assuming `$activeSprint->id`. When implementing `SF-014`, `SF-015`, and `SF-021`, follow the approved `E-03` board/WIP scoping rule (do not edit `DATABASE-DESIGN.md` retroactively during `SF-005`).

---

## 3. Four-Week Roadmap & Official Checkpoints

Effort scale: `Small` = 1 pt, `Medium` = 2 pts, `Large` = 3 pts. Total new development effort: **37 pts** (2 Large, 12 Medium, 7 Small).

| Milestone | Tickets | New Effort | Deliverables & Scope | Official Checkpoint |
|---|---|---|---|---|
| **Week 1 — Foundation and Project Management** | `SF-001`–`SF-005` *(foundation)* + `SF-006`–`SF-010` *(5 new)* | 8 pts | Laravel init, MySQL/Docker setup, requirements, DB design & ERD, planning & backlog, auth (login/logout), `UserRole` enum & policies, Admin user CRUD, project creation & membership, profile suggestion precedence, `Draft`→`Active` lifecycle, working-day calculator (`Asia/Phnom_Penh`). | Login works; project creation works; profile suggestion works. |
| **Week 2 — Backlog and Board** | `SF-011`–`SF-015` *(5 new)* | 10 pts | `sprints` schema stub + `work_items` & `status_histories`, Epic/Story/Task/Bug foundation, sequential item keys (`lockForUpdate()`), backlog CRUD, Alpine.js drag-and-drop reordering, Kanban board (`E-03` scoping), status transitions & history, WIP warnings, working-day age, blocked item management. | Backlog reordering works; Kanban board works. |
| **Week 3 — Sprints and Bug Reports** | `SF-016`–`SF-020` *(5 new)* *(begin `SF-021` late W3 after `SF-014` & `SF-019` merge)* | 10 pts | `sprint_items` snapshot schema, sprint creation & overlap validation, item assignment, start checklist & capacity note, sprint completion & read-only snapshots, planned sprint deletion, bug report form & recipient preview, `S1`–`S4` routing, Laravel database notifications, begin extension work (`SF-021`). | Complete sprint lifecycle demonstrated; bug routing demonstrated. |
| **Week 4 — Extensions and Final Submission** | `SF-021`–`SF-026` *(6 new)* | 9 pts | Attention Feed (`FR-07`), Time Logging (`FR-08`), ≥ 25 meaningful passing automated tests, MySQL 8.4 manual verification, bug fixes, demo seed data, updated installation documentation, final demo prep, submission readiness audit, ready for human-created **`v1.0-submission`** release tag. | All mandatory features & extensions complete; submission ready. |

> The `v1.0-submission` release tag is created manually by the team after final submission audit (`SF-026`), never during `SF-005` or automatically by an AI agent.

---

## 4. Migration Implementation Order

All 9 business tables + Laravel `notifications` table are implemented incrementally in strict FK dependency order. Never edit migrations already merged into `main`.

| Step | Ticket | Migration(s) | Key Constraints & Rules Preserved |
|---|---|---|---|
| 0 | Baseline *(existing)* | `users`, `cache`, `jobs` | Existing merged migrations; leave untouched |
| 1 | `SF-006` | `add_role_to_users_table` | Global `users.role` enum (`C-05`), indexed |
| 2 | `SF-008` | `create_projects_table`, `create_project_members_table` | Unique `key`, `suggested_profile`, `wip_limit_*`, `next_item_number`, unique `(project_id, user_id)` |
| 3 | `SF-011` | `create_sprints_table`, `create_work_items_table`, `create_status_histories_table` | `sprints` created first (`E-02`); `lockForUpdate()` key generation (`D-04`); `RESTRICT` FKs (`C-03`/`D-17`); append-only status history (`C-05`) |
| 4 | `SF-016` | `create_sprint_items_table` | Unique `(sprint_id, work_item_id)` snapshot (`C-01`); `moved_to_sprint_id` `SET NULL` |
| 5 | `SF-019` | `create_bug_details_table`, `create_notifications_table` | Unique 1:1 `work_item_id`; 5 required core fields (`C-02`/`D-12`, `C-04`); DB notifications only (`OD-10`) |
| 6 | `SF-022` | `create_time_entries_table` | Positive integer `minutes`; user ownership FK (`D-02`) |

Same-project integrity (`epic_id`, `sprint_id`, `moved_to_sprint_id`, `related_item_id`, `assignee_id`, `blocked_by_user_id`), single active sprint enforcement, and inclusive sprint date overlap are enforced in Form Requests and `app/Services/` transactions using `lockForUpdate()` on the parent `projects` row, matching [DATABASE-DESIGN.md](DATABASE-DESIGN.md#5-integrity-enforcement-database-vs-application-layer).

---

## 5. Development Dependencies & Parallel Tracks

Every dependency runs strictly from a lower ticket ID to a higher ticket ID (**zero circular dependencies**).

```mermaid
flowchart LR
    SF005["SF-005 Plan"] --> SF006["SF-006 Auth & Role"]
    SF006 --> SF007["SF-007 Admin Users"]
    SF006 --> SF008["SF-008 Projects Core"]
    SF006 --> SF010["SF-010 Working Days"]
    SF008 --> SF009["SF-009 Projects UI"]
    SF008 --> SF011["SF-011 Work Items Core"]
    SF009 --> SF012["SF-012 Backlog UI"]
    SF011 --> SF012
    SF012 --> SF013["SF-013 Backlog DnD"]
    SF010 --> SF014["SF-014 Board Service"]
    SF011 --> SF014
    SF013 --> SF015["SF-015 Board UI"]
    SF014 --> SF015
    SF008 --> SF016["SF-016 Sprints Core"]
    SF011 --> SF016
    SF012 --> SF017["SF-017 Sprints UI"]
    SF016 --> SF017
    SF017 --> SF018["SF-018 Sprint Complete"]
    SF010 --> SF019["SF-019 Bug Core"]
    SF011 --> SF019
    SF012 --> SF020["SF-020 Bug UI"]
    SF019 --> SF020
    SF010 --> SF021["SF-021 Attention Feed"]
    SF014 --> SF021
    SF019 --> SF021
    SF011 --> SF022["SF-022 Time Core"]
    SF012 --> SF023["SF-023 Time UI"]
    SF022 --> SF023
    SF018 --> SF024["SF-024 Seed & Tests"]
    SF020 --> SF024
    SF021 --> SF024
    SF023 --> SF024
    SF024 --> SF025["SF-025 MySQL & Fixes"]
    SF025 --> SF026["SF-026 Docs & Audit"]
```

### Critical Path
`SF-005 → SF-006 → SF-008 → SF-011 → SF-012 → SF-017 → SF-018 → SF-024 → SF-025 → SF-026`

Secondary critical chains required for checkpoints:
- Week 1 checkpoint: `SF-006 → SF-008 → SF-009`
- Week 2 checkpoint: `SF-011 → SF-012 → SF-013 → SF-015` (and `SF-010`/`SF-011 → SF-014 → SF-015`)
- Week 3 checkpoint: `SF-011 → SF-019 → SF-020` (alongside `SF-016 → SF-017 → SF-018`)

### Safe Parallel Development Batches
| Window | Parallel Tickets | Prerequisite Merged |
|---|---|---|
| Week 1 | `SF-007`, `SF-008`, `SF-010` | `SF-006` |
| Week 2 | `SF-012` and `SF-014` | `SF-009`, `SF-010`, `SF-011` |
| Week 3 (first half) | `SF-016` and `SF-019` | `SF-008`, `SF-010`, `SF-011` |
| Week 3 (second half) | `SF-017` and `SF-020` *(plus `SF-021` may start after `SF-014` & `SF-019`)* | `SF-012`, `SF-016`, `SF-019` |
| Week 4 | `SF-021` and `SF-022` *(note: `SF-022` may start anytime after `SF-011`)* | `SF-010`, `SF-011`, `SF-014`, `SF-019` |

### Shared-File Integration Risks
| Shared File | Tickets Touching It | Mitigation |
|---|---|---|
| `routes/web.php` | `SF-006`, `SF-007`, `SF-009`, `SF-012`, `SF-013`, `SF-015`, `SF-017`, `SF-018`, `SF-020`, `SF-021`, `SF-022`, `SF-023` | Group routes in commented per-module blocks; rebase from `main` before opening PR. |
| `resources/views/layouts/app.blade.php` | `SF-006`, `SF-009`, `SF-015`, `SF-017`, `SF-020`, `SF-021`, `SF-023` | Add only the current module's nav link in one minimal line change. |
| `resources/views/work-items/show.blade.php` | `SF-012`, `SF-015`, `SF-020`, `SF-023` | Put status history/blocking, bug details, and time entries into separate Blade partials. |
| `app/Models/User.php` & `app/Models/Project.php` | `SF-008`, `SF-011`, `SF-016`, `SF-019`, `SF-022` | Append only the new module's typed relationship methods. |
| `package.json` & `package-lock.json` | `SF-013` only (`E-04`) | No other ticket adds JS dependencies; avoid parallel edits. |

---

## 6. Provisional Five-Member Workload Distribution

> **Status: Provisional draft for team discussion (`E-05`).** Individual skills, availability, GitHub usernames, and commitments are not yet known. Actual ticket `Assignee` and `Reviewer` fields in [docs/BACKLOG.md](BACKLOG.md) remain **`Pending`** until confirmed by Group 09. No completed work or AI sessions are attributed to any member here.

**Official Group 09 Members:**
1. Choeun Nary
2. Oum Rachanpisal
3. Toch Nita
4. Try Limhai *(currently responsible for preparing the initial submission package)*
5. Khorn Sopheaktra

| Member | Week 1 | Week 2 | Week 3 | Week 4 | Tickets | Effort Pts |
|---|---|---|---|---|---|---|
| **Choeun Nary** | `SF-008` (M, 2) | `SF-014` (M, 2) | `SF-020` (M, 2) | `SF-023` (S, 1) | 4 | **7 pts** |
| **Oum Rachanpisal** | `SF-007` (S, 1) | `SF-011` (L, 3) | `SF-017` (M, 2) | `SF-021` (S, 1) | 4 | **7 pts** |
| **Toch Nita** | `SF-009` (M, 2) | `SF-013` (S, 1) | `SF-016` (L, 3) | `SF-025` (M, 2) | 4 | **8 pts** |
| **Try Limhai** | `SF-006` (M, 2) | `SF-012` (M, 2) | `SF-018` (S, 1) | `SF-024` (M, 2) | 4 | **7 pts** |
| **Khorn Sopheaktra** | `SF-010` (S, 1) | `SF-015` (M, 2) | `SF-019` (M, 2) | `SF-022` (M, 2), `SF-026` (S, 1) | 5 | **8 pts** |

*Totals: 21 new tickets, 37 effort points (7–8 pts per member, balancing `Large` tickets `SF-011` and `SF-016` and Try Limhai's initial submission preparation).*

---

## 7. Provisional Weekly Role Rotation

Each member holds one coordination role per week and rotates weekly without repeating a role. **Roles do not prevent members from implementing tickets in other modules.**

| Week | Scrum Master | Tech Lead | Backend | Frontend | QA |
|---|---|---|---|---|---|
| **Week 1** | Try Limhai | Choeun Nary | Oum Rachanpisal | Toch Nita | Khorn Sopheaktra |
| **Week 2** | Choeun Nary | Oum Rachanpisal | Toch Nita | Khorn Sopheaktra | Try Limhai |
| **Week 3** | Oum Rachanpisal | Toch Nita | Khorn Sopheaktra | Try Limhai | Choeun Nary |
| **Week 4** | Toch Nita | Khorn Sopheaktra | Try Limhai | Choeun Nary | Oum Rachanpisal |

**Brief role duties:**
- **Scrum Master:** Keeps GitHub Projects updated, checks checkpoint readiness, facilitates weekly retrospective.
- **Tech Lead:** Coordinates shared-file merges, reviews database/service design adherence, monitors `main` stability.
- **Backend:** Supports migration, policy, Form Request, enum, and `app/Services/` reviews.
- **Frontend:** Supports Blade, Tailwind CSS, accessibility, and Alpine.js (`SF-013`+) reviews.
- **QA:** Checks automated tests, runs manual happy-path/error checks (and MySQL checks in Week 4), verifies Pint passes.

---

## 8. GitHub Projects Configuration (Pending Human Creation)

> No remote GitHub project, issues, milestones, or labels are created during `SF-005`, and no `gh` CLI is installed. Set up the board manually in GitHub after team review using the structure below.

### Board Columns (Status Field)
1. `Backlog`
2. `To do`
3. `In progress`
4. `In review`
5. `Done`

### Milestones (4)
1. `Week 1 — Foundation and Project Management`
2. `Week 2 — Backlog and Board`
3. `Week 3 — Sprints and Bug Reports`
4. `Week 4 — Extensions and Final Submission`

### Custom Fields (5)
| Field | Type | Values |
|---|---|---|
| `Status` | Single select | `Backlog`, `To do`, `In progress`, `In review`, `Done` |
| `Assignee` | Built-in | GitHub member (assigned once team confirms) |
| `Milestone` | Built-in | One of the 4 weekly milestones |
| `Priority` | Single select | `High`, `Medium`, `Low` |
| `Effort` | Single select | `Small`, `Medium`, `Large` |

### Labels (6)
- `Documentation`
- `Backend`
- `Frontend`
- `Testing`
- `Bug`
- `Enhancement`

### Setup Steps (After Human Approval)
1. Create the 4 milestones and 6 labels in the GitHub repository.
2. Create one GitHub Project board with the 5 Status columns and `Priority`/`Effort` fields.
3. Copy each ticket from [docs/BACKLOG.md](BACKLOG.md) into a GitHub issue with matching title (`SF-006: ...`), milestone, labels, and effort. Leave `Assignee` unassigned until the team confirms.
4. Move `SF-001`–`SF-004` to `Done`, `SF-005` to `In review` (until PR merges), and `SF-006`–`SF-026` to `Backlog` or Week 1 `To do`.

---

## 9. Testing Strategy

Automated tests run with `php artisan test` against in-memory SQLite (`phpunit.xml`). **The 2 default Laravel example tests do not count toward the ≥ 25 meaningful business-rule test requirement.**

### Planned Automated Test Scenarios (32)

| # | Scenario / Mandatory Business Rule | Ticket(s) |
|---|---|---|
| 1 | Guest redirect to login; valid login and logout | `SF-006` |
| 2 | Public self-registration, email verification, and password reset routes absent | `SF-006` |
| 3 | Admin-only user management CRUD; non-Admin receives HTTP `403` | `SF-007` |
| 4 | Unassigned project access returns HTTP `403` for PM/PO/Dev/QA; Admin views all | `SF-008`, `SF-009` |
| 5 | Role restrictions (`403`) for PO/Dev/QA on project create/settings/members/WIP/sprints | `SF-009`, `SF-014`, `SF-017` |
| 6 | Profile suggestion precedence — all 6 rule branches (`Formal`×3, `Lite`, `Standard`×2) | `SF-008` |
| 7 | Project starts `Draft`, override allowed in `Draft`, profile locked when `Active` | `SF-009` |
| 8 | `Lite` project hides Sprints link and enforces `D-16` response on direct URL | `SF-009` |
| 9 | Dev/QA receive HTTP `403` when creating, editing, or reordering backlog items | `SF-012`, `SF-013` |
| 10 | Sequential project-scoped item keys across all 4 types (`SF-1`, `SF-2`, ...), unique & monotonic | `SF-011` |
| 11 | Direct `Bug` creation blocked (`C-02`/`D-12`); work item deletion disabled (`C-03`/`D-17`) | `SF-012` |
| 12 | Same-project parent `Epic` check (cross-project & nested rejected); `Epic` excluded from board/sprints | `SF-012`, `SF-015`, `SF-017` |
| 13 | Backlog drag-and-drop reordering persists ascending integer `position` across reload | `SF-013` |
| 14 | Priority enum validation (default `Medium`), `story_points >= 0`, `estimated_minutes` nullable/`>= 0` | `SF-012` |
| 15 | Status transitions across all 4 columns write `status_histories`; no-op move writes none | `SF-014` |
| 16 | First `In progress` sets `started_at`; returning later preserves original timestamp | `SF-014` |
| 17 | Moving to `Done` sets `done_at`; leaving `Done` clears `done_at` & increments `reopened_count` | `SF-014` |
| 18 | WIP limits disabled by default; when exceeded (matching `E-03` board scope), warn without blocking move | `SF-014`, `SF-015` |
| 19 | Working-day calculation (`Asia/Phnom_Penh`, Mon–Fri; Fri→Mon = 1 day; Sat/Sun excluded) | `SF-010` |
| 20 | Blocked item requires reason & same-project owner; unblock clears 4 fields without writing `status_histories` | `SF-014` |
| 21 | Inclusive sprint date overlap rejected (e.g., `2026-01-10` end vs. `2026-01-10` start) | `SF-016` |
| 22 | Single active sprint per project enforced; separate projects may each have one active sprint | `SF-016` |
| 23 | Sprint `capacity` nullable in `Planned`, required `>= 0` on start; over-capacity requires note | `SF-016` |
| 24 | Sprint completion writes `sprint_items` snapshot before moving unfinished items (`status != Done`) | `SF-016`, `SF-018` |
| 25 | Completed sprint is read-only (edits & membership changes rejected) | `SF-016`, `SF-018` |
| 26 | Deleting `Planned` sprint removes sprint and returns items to top of backlog | `SF-016`, `SF-017` |
| 27 | `S1` bug with active sprint adds to active sprint & notifies PM, PO, and related item's developer | `SF-019` |
| 28 | `S1` bug without active sprint goes to top of backlog (no auto-sprint) & notifies recipients | `SF-019` |
| 29 | `S2` bug sets `plan_by_date` (+1 working day) & flags PM/PO; `S3`/`S4` go to backlog top with `needs_triage = true` | `SF-019` |
| 30 | Bug report form shows recipient preview pre-submission; enforces 5 required fields & database notifications only | `SF-019`, `SF-020` |
| 31 | Attention Feed per project (blocked `> 3` working days, WIP exceeded, open `S1` bugs); resolved warnings disappear | `SF-021` |
| 32 | Time entries: positive `minutes` validated, edit/delete others returns `403`, logged vs. estimated shown in hours/minutes | `SF-022`, `SF-023` |

### MySQL 8.4 Manual Integration & Concurrency Verification (`SF-025`)
SQLite tests do not exercise InnoDB row locking. Manually verify against Docker MySQL 8.4 before submission:
1. Run all migrations and `DatabaseSeeder` cleanly from an empty database (with human approval if resetting local data).
2. Confirm `lockForUpdate()` prevents duplicate sequential item keys under concurrent requests.
3. Confirm `lockForUpdate()` prevents two simultaneous `Active` sprints or overlapping sprint dates in one project.
4. Confirm foreign key `RESTRICT`, `CASCADE`, and `SET NULL` behaviors (including deleting a `Planned` sprint targeted by `sprint_items.moved_to_sprint_id`).
5. Confirm `notifications` table stores and retrieves JSON notification payloads properly.
6. Check query counts on Backlog and Kanban Board views to verify eager loading prevents N+1 queries.
7. Confirm timestamps and date-only comparisons work correctly in `Asia/Phnom_Penh`.

---

## 10. Team Collaboration, Integration & Review Workflow

1. **One ticket per branch:** branch from up-to-date `main` as `feature/SF-000-short-description`.
2. **No direct pushes to `main`.**
3. **Commit convention:** start every commit with the ticket ID: `SF-000 type: summary` (e.g., `SF-006 feat: add authentication and role enum`).
4. **Before opening a PR:** run `php artisan test` and `./vendor/bin/pint --test` locally; verify no secrets or `.env` are staged.
5. **Pull request review:** link the ticket, explain changes and testing, and get **at least one teammate review** before merging.
6. **AI sessions:** work on **one ticket per Antigravity CLI session**, present a plan and wait for human approval before editing, and record every session in [docs/AI-LOG.md](AI-LOG.md) (**at least 3 actual entries per person per week**; never fabricate entries).
7. **Weekly retrospective:** complete `docs/retrospectives/sprint-01.md` through `sprint-04.md` after each week using [docs/retrospectives/README.md](retrospectives/README.md).
8. **Shared understanding:** every member must be able to explain the submitted codebase during the final demo/defense.

---

## 11. Submission Readiness Checklists

### Initial Submission Readiness Checklist (Current Stage — Planning Package)
- [x] `SF-001`–`SF-004` merged into `main` (`b4ed178`).
- [x] Official Group 09 members recorded in project docs.
- [x] Requirements baseline (`docs/REQUIREMENTS.md`) approved (Checkpoints B & C; targeted Checkpoint D updates).
- [x] Database design (`docs/DATABASE-DESIGN.md`) and Mermaid ERD (`docs/ERD.md`) approved (Checkpoint D).
- [ ] `SF-005` (`docs/DEVELOPMENT-PLAN.md`, `docs/BACKLOG.md`, `docs/AI-LOG.md`) reviewed by a teammate and merged into `main`.
- [ ] Team confirms provisional workload distribution, role rotation, and GitHub usernames.
- [ ] Remote GitHub Projects board, 4 milestones, 6 labels, and issues created after approval.
- [ ] Human-only fields in `docs/AI-LOG.md` completed and verified (actual entries only).

### Final Submission Readiness Checklist (End of Week 4 — `SF-026`)
- [ ] All mandatory modules (`FR-01`–`FR-06`) and both extensions (`FR-07` Attention Feed, `FR-08` Time Logging) merged into `main`.
- [ ] All 4 official weekly checkpoints demonstrated.
- [ ] Deferred decisions `D-07`–`D-11` and `D-13`–`D-16` resolved and documented in their PRs/code.
- [ ] `php artisan test` passes with **≥ 25 meaningful business-rule tests** (excluding the 2 default Laravel tests).
- [ ] `./vendor/bin/pint --test` passes with zero style errors.
- [ ] MySQL 8.4 manual verification completed and recorded (`SF-025`).
- [ ] `DatabaseSeeder` creates all 5 demo role accounts (placeholder credentials only) and representative demo data (`SF-024`).
- [ ] `README.md` installation, MySQL, seed, test, and troubleshooting instructions verified on a fresh setup (`SF-026`).
- [ ] `.env` ignored and untracked; no secrets, keys, or tokens anywhere in git history.
- [ ] `docs/AI-LOG.md` contains ≥ 3 actual AI session log entries per person per week.
- [ ] Weekly retrospectives (`sprint-01.md`–`sprint-04.md`) completed honestly.
- [ ] Every PR has teammate review; every member understands the submitted code.
- [ ] Human creates and pushes the **`v1.0-submission`** release tag (never automated by AI).
