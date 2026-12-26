# SprintFlow Project Backlog

- **Ticket:** `SF-005` (`PROMPT-004`)
- **Project:** SprintFlow — Group 09 (5 students, 4 weeks)
- **Total tickets:** **26** (5 existing foundation tickets `SF-001`–`SF-005` + **21 new development tickets `SF-006`–`SF-026`**)
- **Total new effort:** 37 points (`Small` = 1 pt, `Medium` = 2 pts, `Large` = 3 pts)
- **Related documents:** [Development Plan](DEVELOPMENT-PLAN.md), [Requirements Baseline](REQUIREMENTS.md), [Database Design](DATABASE-DESIGN.md), [ERD](ERD.md), [AGENTS.md](../AGENTS.md)

> **Important:** Actual `Assignee` and `Reviewer` values for all development tickets (`SF-006`–`SF-026`) remain **`Pending`** until confirmed by Group 09 (`E-05`). Deferred decisions (`D-07`–`D-11`, `D-13`–`D-16`) must be resolved before coding the mapped ticket. Do not create remote GitHub issues automatically during `SF-005`.

---

## 1. Existing Foundation Tickets (`SF-001`–`SF-005`)

| ID | Title | Milestone | Labels | Status | Reference |
|---|---|---|---|---|---|
| `SF-001` | Laravel initialization | Week 1 | Backend | Done | Commit `f50512f` |
| `SF-002` | Project foundation and MySQL | Week 1 | Documentation, Backend | Done | PR #1 (`e0aa3e7`) |
| `SF-003` | Requirements specification | Week 1 | Documentation | Done | PR #2 (`cac9942`) |
| `SF-004` | Database design and ERD | Week 1 | Documentation | Done | PR #3 (`b4ed178`) |
| `SF-005` | Project planning and task breakdown | Week 1 | Documentation | In progress | Branch `feature/SF-005-project-planning` |

---

## 2. Ticket Summary Table (`SF-006`–`SF-026`)

| ID | Title | Milestone | Priority | Effort | Labels | Dependencies | Deferred |
|---|---|---|---|---|---|---|---|
| `SF-006` | Authentication, `UserRole` enum, `users.role` migration, app layout & demo role seeder | Week 1 | High | Medium (2) | Backend, Frontend, Testing | `SF-005` | None |
| `SF-007` | Admin user management CRUD & `UserPolicy` | Week 1 | Medium | Small (1) | Backend, Frontend, Testing | `SF-006` | None |
| `SF-008` | Projects schema, models, `ProjectPolicy` & profile suggestion service | Week 1 | High | Medium (2) | Backend, Testing | `SF-006` | `D-10`, `D-16` |
| `SF-009` | Project creation, profile override, Draft→Active lifecycle & membership UI | Week 1 | High | Medium (2) | Backend, Frontend, Testing | `SF-008` | None |
| `SF-010` | Working-day calculator service (`Asia/Phnom_Penh`, Mon–Fri) | Week 1 | High | Small (1) | Backend, Testing | `SF-006` | `D-08` |
| `SF-011` | Work items & status history schema, `sprints` stub, enums, key generator & `WorkItemPolicy` | Week 2 | High | Large (3) | Backend, Testing | `SF-008` | None |
| `SF-012` | Backlog CRUD, Epic linking & item detail view | Week 2 | High | Medium (2) | Backend, Frontend, Testing | `SF-009`, `SF-011` | None |
| `SF-013` | Backlog drag-and-drop reordering (installs Alpine.js) | Week 2 | High | Small (1) | Backend, Frontend, Testing | `SF-012` | None |
| `SF-014` | Kanban board service: transitions, history, WIP limits & blocking | Week 2 | High | Medium (2) | Backend, Testing | `SF-010`, `SF-011` | `D-09` |
| `SF-015` | Kanban board UI, drag-and-drop status changes & WIP settings page | Week 2 | High | Medium (2) | Backend, Frontend, Testing | `SF-013`, `SF-014` | None |
| `SF-016` | Sprint snapshot schema (`sprint_items`), `SprintService` & `SprintPolicy` | Week 3 | High | Large (3) | Backend, Testing | `SF-008`, `SF-011` | `D-14`, `D-15` |
| `SF-017` | Sprint CRUD, item assignment, start checklist & delete Planned sprint UI | Week 3 | High | Medium (2) | Backend, Frontend, Testing | `SF-012`, `SF-016` | None |
| `SF-018` | Sprint completion UI & read-only completed sprint snapshot view | Week 3 | High | Small (1) | Backend, Frontend, Testing | `SF-017` | None |
| `SF-019` | Bug details schema, notifications table, `BugReportService` & notification class | Week 3 | High | Medium (2) | Backend, Testing | `SF-010`, `SF-011` | `D-07` |
| `SF-020` | Bug report UI, recipient preview, triage/deadline badges & notification inbox | Week 3 | High | Medium (2) | Backend, Frontend, Testing | `SF-012`, `SF-019` | None |
| `SF-021` | Attention Feed service & per-project view *(start late Week 3)* | Week 4 | Medium | Small (1) | Enhancement, Backend, Frontend, Testing | `SF-010`, `SF-014`, `SF-019` | `D-13` |
| `SF-022` | Time Logging schema, model, `TimeEntryPolicy` & CRUD | Week 4 | Medium | Medium (2) | Enhancement, Backend, Testing | `SF-011` | None |
| `SF-023` | Time Logging UI & logged vs. estimated comparison | Week 4 | Medium | Small (1) | Enhancement, Frontend, Testing | `SF-012`, `SF-022` | `D-11` |
| `SF-024` | Demo seed data (`DatabaseSeeder`) & automated test suite audit (≥ 25 tests) | Week 4 | High | Medium (2) | Testing, Backend | `SF-018`, `SF-020`, `SF-021`, `SF-023` | None |
| `SF-025` | MySQL 8.4 verification & cross-module bug fixes | Week 4 | High | Medium (2) | Bug, Backend, Testing | `SF-024` | None |
| `SF-026` | Installation docs, submission readiness audit & final demo prep | Week 4 | High | Small (1) | Documentation | `SF-025` | None |

---

## 3. Issue-Ready Development Tickets

### Week 1 — Foundation and Project Management

#### `SF-006`: Authentication, `UserRole` enum, `users.role` migration, app layout & demo role seeder
- **Milestone:** Week 1 — Foundation and Project Management
- **Labels:** `Backend`, `Frontend`, `Testing` | **Priority:** High | **Effort:** Medium (2)
- **Assignee:** Pending | **Reviewer:** Pending
- **Dependencies:** `SF-005`
- **Requirement refs:** `FR-01`, `AC-01`, `OD-03`, `OD-05`, `OD-14`, `C-05`, Tech Req #3, #10
- **Deferred decisions:** None
- **Objective:** Enable secure login/logout with the five fixed roles, set the `Asia/Phnom_Penh` timezone, establish the shared Blade layout shell, and seed one demo account per role.
- **Implementation scope:**
  - New migration `add_role_to_users_table` (indexed `role` string column, default `'developer'`; do not edit baseline migration).
  - `App\Enums\UserRole` (`admin`, `project_manager`, `product_owner`, `developer`, `qa`) with `label()`.
  - Update `User` model (`$fillable`, `role` cast to `UserRole`) and `UserFactory` role helper states.
  - Set application timezone to `Asia/Phnom_Penh` in `config/app.php`.
  - Auth controller, Form Request, login/logout routes & Blade login view (CSRF enabled, session regeneration).
  - Shared `resources/views/layouts/app.blade.php` with Tailwind CSS, nav bar placeholder, flash alerts, user role badge, and logout form.
  - `DemoUserSeeder` creating one demo account per role with placeholder, non-production credentials (`OD-14`).
  - Do **not** add self-registration, email verification, password reset routes, or Alpine.js (`E-04`).
- **Acceptance criteria:**
  - Guests visiting protected routes are redirected to login.
  - Valid credentials log in and regenerate session; logout invalidates session.
  - No self-registration, email verification, or password reset routes exist.
  - `DemoUserSeeder` seeds all 5 roles with `UserRole` casts.
  - `config('app.timezone')` returns `Asia/Phnom_Penh`.
- **Required automated tests / verification:**
  - Guest redirect, valid login, invalid login validation failure, and logout.
  - Assert registration/verification/password-reset routes are absent.
  - Run `DemoUserSeeder` test asserting 5 role accounts exist.
  - `php artisan test` and `./vendor/bin/pint --test`.

---

#### `SF-007`: Admin user management CRUD & `UserPolicy`
- **Milestone:** Week 1 — Foundation and Project Management
- **Labels:** `Backend`, `Frontend`, `Testing` | **Priority:** Medium | **Effort:** Small (1)
- **Assignee:** Pending | **Reviewer:** Pending
- **Dependencies:** `SF-006`
- **Requirement refs:** `FR-01`, `AC-01`, `OD-03`, `OD-14`
- **Deferred decisions:** None
- **Objective:** Allow Admins to create, list, and edit user accounts and assign fixed roles while blocking all non-Admin roles.
- **Implementation scope:**
  - `UserPolicy` (`viewAny`, `create`, `update`) allowing only `UserRole::Admin`.
  - `UserController` (index, create, store, edit, update), Form Requests validating name, unique email, password (required on create, optional on update), and valid `UserRole`.
  - Blade views for user list and create/edit form; Admin-only nav link in shared layout.
- **Acceptance criteria:**
  - Admin can list, create, and update users including changing roles.
  - PM, PO, Developer, and QA receive HTTP `403` on all user management routes.
  - Duplicate email and invalid role fail validation.
- **Required automated tests / verification:**
  - Admin can list/create/update users; non-Admin roles receive `403`.
  - Validation failures for duplicate email, missing name, invalid role.
  - `php artisan test` and `./vendor/bin/pint --test`.

---

#### `SF-008`: Projects schema, models, `ProjectPolicy` & profile suggestion service
- **Milestone:** Week 1 — Foundation and Project Management
- **Labels:** `Backend`, `Testing` | **Priority:** High | **Effort:** Medium (2)
- **Assignee:** Pending | **Reviewer:** Pending
- **Dependencies:** `SF-006`
- **Requirement refs:** `FR-02`, `AC-02`, `OD-03`, `OD-06`, `OD-07`, `C-05`
- **Deferred decisions:** **`D-10`** (whether PO/Dev/QA can view assigned `Draft` projects or only `Active`), **`D-16`** (`403` vs. `404` on direct Sprints URL for `Lite` projects) — resolve before coding.
- **Objective:** Implement the `projects` and `project_members` schema, project enums, models, `ProjectPolicy`, and profile suggestion rule engine.
- **Implementation scope:**
  - Migrations `create_projects_table` and `create_project_members_table` per `DATABASE-DESIGN.md` §3.2–3.3 (unique `key`, `suggested_profile`, `wip_limit_*`, `next_item_number`, unique `(project_id, user_id)`, explicit FK delete rules).
  - Enums: `ProjectCriticality`, `ProjectProfile`, `ProjectStatus` (`draft`, `active`).
  - `Project` model (typed relationships: `creator`, `members`), `User::projects()` / `User::createdProjects()`, and `ProjectFactory`.
  - `App\Services\ProjectProfileSuggester` implementing strict precedence: `Formal` (`external_customer` OR `contract` OR `high` criticality) → `Lite` (`team_size <= 3` AND `duration_weeks <= 6`) → `Standard`.
  - `ProjectPolicy` enforcing `OD-03` matrix, `D-10` Draft visibility rule, and `D-16` Lite sprint-access rule.
- **Acceptance criteria:**
  - All 6 profile suggestion precedence cases return the exact expected `ProjectProfile`.
  - Schema matches `DATABASE-DESIGN.md` §3.2–3.3 with no role column on `project_members`.
  - `ProjectPolicy` denies unassigned projects for non-Admins and blocks PO/Dev/QA from project creation/management.
- **Required automated tests / verification:**
  - Unit tests covering all 6 branches of `ProjectProfileSuggester`.
  - Policy/feature tests for Admin vs. assigned/unassigned PM, PO, Dev, QA (`D-10` behavior verified).
  - `php artisan test` and `./vendor/bin/pint --test`.

---

#### `SF-009`: Project creation, profile override, Draft→Active lifecycle & membership UI
- **Milestone:** Week 1 — Foundation and Project Management
- **Labels:** `Backend`, `Frontend`, `Testing` | **Priority:** High | **Effort:** Medium (2)
- **Assignee:** Pending | **Reviewer:** Pending
- **Dependencies:** `SF-008`
- **Requirement refs:** `FR-02`, `AC-02`, `OD-03`, `OD-06`, `OD-07`, `C-05`
- **Deferred decisions:** None (uses `D-10` and `D-16` decided in `SF-008`)
- **Objective:** Deliver project creation, membership management, profile preview/override while `Draft`, activation to `Active`, and hiding the Sprints link for `Lite` projects — completing the **Week 1 checkpoint**.
- **Implementation scope:**
  - `ProjectController` (index, create, store, show, edit, update, activate) and `ProjectMemberController` (store, destroy).
  - Form Requests validating `key`, `name`, `objective`, `team_size >= 1`, `duration_weeks >= 1`, `external_customer`, `contract`, `criticality`, optional profile override (allowed only in `Draft`).
  - Wrap project creation in `DB::transaction()` so creator is added to `project_members` atomically (`DATABASE-DESIGN.md` §7).
  - Blade views: project list (eager loaded `withCount('members')`, scoped for non-Admins), create/edit form showing `suggested_profile`, project overview with member assignment UI, Activate button (while `Draft`), and conditional Sprints nav link hidden on `Lite` projects.
- **Acceptance criteria:**
  - Admin/PM can create a `Draft` project, see the suggested profile, accept or override it while `Draft`, and activate (`Draft` → `Active`).
  - Profile change attempts on `Active` projects are rejected.
  - Admin/PM can assign and remove project members without duplicates.
  - `Lite` projects hide the Sprints nav link; unassigned users receive `403`.
  - PO/Dev/QA cannot create projects, change settings, or manage members (`403`).
- **Required automated tests / verification:**
  - Project creation adds creator to `project_members` and stores `suggested_profile`.
  - Override works in `Draft`, fails in `Active`.
  - Unassigned project returns `403`; PO/Dev/QA receive `403` on create/update/members/activate.
  - `Lite` project hides Sprints link and enforces `D-16` direct-URL response.
  - `php artisan test` and `./vendor/bin/pint --test`.

---

#### `SF-010`: Working-day calculator service (`Asia/Phnom_Penh`, Mon–Fri)
- **Milestone:** Week 1 — Foundation and Project Management
- **Labels:** `Backend`, `Testing` | **Priority:** High | **Effort:** Small (1)
- **Assignee:** Pending | **Reviewer:** Pending
- **Dependencies:** `SF-006`
- **Requirement refs:** `FR-04`, `FR-06`, `FR-07`, `OD-05`
- **Deferred decisions:** **`D-08`** (working-day rounding rules and weekend start timestamp handling) — resolve before coding.
- **Objective:** Provide one reusable PHP service for Monday–Friday working-day math in `Asia/Phnom_Penh` so board age, blocked duration, `S2` bug planning deadlines, and Attention Feed stay consistent.
- **Implementation scope:**
  - `App\Services\WorkingDayCalculator` with clear methods: `workingDaysBetween(CarbonInterface $start, CarbonInterface $end): int` and `addWorkingDays(CarbonInterface $date, int $days): CarbonImmutable`.
  - Convert inputs to `Asia/Phnom_Penh`, exclude Saturdays and Sundays, no public holiday calendar (`OD-05`).
- **Acceptance criteria:**
  - Friday → Monday counts as 1 working day.
  - Saturday/Sunday spans do not increment working-day counts.
  - `addWorkingDays(Friday, 1)` returns the following Monday.
  - Rounding and weekend start behavior follow the approved `D-08` decision.
- **Required automated tests / verification:**
  - Unit tests covering weekday, Fri→Mon, weekend start/end (`D-08`), multi-week spans, and timezone boundary cases.
  - `php artisan test` and `./vendor/bin/pint --test`.

---

### Week 2 — Backlog and Board

#### `SF-011`: Work items & status history schema, `sprints` stub, enums, key generator & `WorkItemPolicy`
- **Milestone:** Week 2 — Backlog and Board
- **Labels:** `Backend`, `Testing` | **Priority:** High | **Effort:** Large (3)
- **Assignee:** Pending | **Reviewer:** Pending
- **Dependencies:** `SF-008`
- **Requirement refs:** `FR-03`, `FR-04`, `AC-03`, `OD-03`, `D-01`, `D-03`, `D-04`, `C-02`, `C-03`, `C-05`, `E-02`
- **Deferred decisions:** None
- **Objective:** Establish the core database schema and authorization foundation for work items, status history, and safe sequential key generation, including the minimal `sprints` table stub (`E-02`).
- **Implementation scope:**
  - Migrations in exact order (`E-02`):
    1. `create_sprints_table` (per `DATABASE-DESIGN.md` §3.4 — schema only, no Sprint service/UI yet).
    2. `create_work_items_table` (per §3.5 — unique `(project_id, item_number)` & `(project_id, item_key)`, `RESTRICT` FKs per `C-03`/`D-17`, blocking fields per `D-05`).
    3. `create_status_histories_table` (per §3.8 — `from_status` `NOT NULL`, append-only `changed_at`).
  - Enums: `SprintStatus`, `WorkItemType`, `WorkItemPriority` (`low`, `medium`, `high`, `critical`), `WorkItemStatus` (`todo`, `in_progress`, `review`, `done`).
  - Models & factories: minimal `Sprint` model/factory; full `WorkItem` and `StatusHistory` (`public $timestamps = false;`) models/factories; typed relationships on `Project` and `User`.
  - `App\Services\WorkItemKeyGenerator`: locks `projects` row with `lockForUpdate()` inside `DB::transaction()`, allocates `"{$project->key}-{$number}"`, increments `next_item_number` monotonically.
  - Guard in `Project` update/FormRequest rejecting `projects.key` edits once `workItems()->exists()` (`C-05`).
  - `WorkItemPolicy`: manage/reorder backlog for Admin/PM/PO; move board cards for all assigned roles; deny `delete` (`C-03`/`D-17`).
- **Acceptance criteria:**
  - Migrations run cleanly on SQLite and match `DATABASE-DESIGN.md` columns, indexes, and FK delete rules.
  - Sequential keys increment monotonically per project across all 4 types (`SF-1`, `SF-2`, `SF-3`) and never reuse numbers.
  - `projects.key` cannot be changed after the project's first work item exists.
  - `WorkItemPolicy` enforces `OD-03` permissions and denies deletion.
- **Required automated tests / verification:**
  - Key generation tests (single project sequential across types, separate projects independent, duplicate constraint protection).
  - Key lock test after first work item created.
  - Policy unit/feature tests for all 5 roles including denied delete.
  - `php artisan test` and `./vendor/bin/pint --test`.

---

#### `SF-012`: Backlog CRUD, Epic linking & item detail view
- **Milestone:** Week 2 — Backlog and Board
- **Labels:** `Backend`, `Frontend`, `Testing` | **Priority:** High | **Effort:** Medium (2)
- **Assignee:** Pending | **Reviewer:** Pending
- **Dependencies:** `SF-009`, `SF-011`
- **Requirement refs:** `FR-03`, `AC-03`, `OD-03`, `OD-08`, `D-01`, `D-03`, `D-04`, `C-02`, `C-03`
- **Deferred decisions:** None
- **Objective:** Deliver backlog listing, creation/editing of `Epic`, `Story`, and `Task` items (blocking direct `Bug` creation per `C-02`), same-project Epic linking, and the work item detail page.
- **Implementation scope:**
  - `WorkItemController` (index/backlog, create, store, show, edit, update — **no** destroy route per `C-03`/`D-17`).
  - `StoreWorkItemRequest` & `UpdateWorkItemRequest`: reject `type = 'bug'` (`C-02`/`D-12`), validate `priority` (`WorkItemPriority`, default `Medium`), `story_points >= 0`, `estimated_minutes` nullable/`>= 0`, same-project `epic_id` (must have `type = 'epic'`; no nested Epics), same-project member `assignee_id`.
  - Eager-loaded backlog Blade view (`with(['epic', 'assignee'])`, `whereNull('sprint_id')->orderBy('position')`).
  - Modular `resources/views/work-items/show.blade.php` structured with partial slots so later tickets (`SF-015`, `SF-020`, `SF-023`) plug in cleanly without conflicts.
- **Acceptance criteria:**
  - Admin, PM, and PO can create and edit `Epic`, `Story`, and `Task` items; Dev/QA receive `403`.
  - Direct `Bug` creation via backlog form/endpoint fails validation (`C-02`).
  - Cross-project `epic_id`, non-Epic parent, nested Epic, and non-member `assignee_id` fail validation.
  - Default priority is `Medium`; negative `story_points` or `estimated_minutes` fail validation.
  - No work item delete route/button exists (`C-03`).
- **Required automated tests / verification:**
  - Backlog CRUD happy path + validation failures (direct Bug, cross-project Epic, nested Epic, negative points/minutes, invalid priority).
  - Dev/QA receive `403` on create/update; unassigned users receive `403`.
  - Confirm no delete route exists.
  - `php artisan test` and `./vendor/bin/pint --test`.

---

#### `SF-013`: Backlog drag-and-drop reordering (installs Alpine.js)
- **Milestone:** Week 2 — Backlog and Board
- **Labels:** `Backend`, `Frontend`, `Testing` | **Priority:** High | **Effort:** Small (1)
- **Assignee:** Pending | **Reviewer:** Pending
- **Dependencies:** `SF-012`
- **Requirement refs:** `FR-03`, `AC-03`, `OD-03`, `OD-08`, `E-04`
- **Deferred decisions:** None
- **Objective:** Install approved **Alpine.js** (`E-04`) and enable persistent drag-and-drop reordering of backlog items by authorized roles — satisfying the backlog portion of the **Week 2 checkpoint**.
- **Implementation scope:**
  - Install Alpine.js (`npm install alpinejs`), register in `resources/js/app.js`, commit updated `package.json` & `package-lock.json`, rebuild assets.
  - `ReorderBacklogRequest` & controller action updating ascending integer `position` inside `DB::transaction()`.
  - Validate every submitted ID belongs to the project and is currently in the backlog (`sprint_id IS NULL`).
  - Alpine.js drag-and-drop interaction on the backlog view (with CSRF header) plus simple keyboard/move fallback controls.
- **Acceptance criteria:**
  - Admin, PM, and PO can reorder backlog items via drag-and-drop; new order persists across page reload.
  - Dev/QA receive HTTP `403` on reorder endpoint.
  - Cross-project item IDs or non-backlog item IDs fail validation.
  - Alpine.js builds cleanly with `npm run build`.
- **Required automated tests / verification:**
  - Reorder endpoint persists expected `position` values for Admin/PM/PO.
  - Dev/QA receive `403`; cross-project/sprint-assigned IDs rejected.
  - `npm run build`, `php artisan test`, and `./vendor/bin/pint --test`.

---

#### `SF-014`: Kanban board service: transitions, history, WIP limits & blocking
- **Milestone:** Week 2 — Backlog and Board
- **Labels:** `Backend`, `Testing` | **Priority:** High | **Effort:** Medium (2)
- **Assignee:** Pending | **Reviewer:** Pending
- **Dependencies:** `SF-010`, `SF-011`
- **Requirement refs:** `FR-04`, `AC-04`, `OD-03`, `OD-04`, `OD-05`, `OD-13`, `D-05`, `C-05`, `E-03`
- **Deferred decisions:** **`D-09`** (confirming which roles may block/unblock board cards) — resolve before coding.
- **Objective:** Implement atomic Kanban status transitions, lifecycle timestamps, append-only status history, blocking/unblocking, per-column WIP warnings matching `E-03` board scope, and WIP limit settings persistence.
- **Implementation scope:**
  - `App\Services\BoardTransitionService`:
    - `move()`: `lockForUpdate()` on `work_items`, rejects `Epic`, allows free movement across all 4 columns (`OD-13`), skips no-op same-status moves, updates `status_changed_at`, sets `started_at` **only** on first `in_progress`, sets `done_at` on `done`, clears `done_at` & increments `reopened_count` leaving `done`, inserts `status_histories` row.
    - `block()` / `unblock()`: requires `blocked_reason` and same-project `blocked_by_user_id`; sets/clears all 4 blocking fields (`D-05`) without touching `status_histories`.
    - `boardItemsQuery(Project $project)`: applies **`E-03`** scope (active sprint's non-`Epic` items if `Standard`/`Formal` with active sprint; otherwise all project non-`Epic` items).
    - `wipStatus(Project $project)`: counts items per column using the **same `E-03` scope** and compares against nullable `projects.wip_limit_*` (`OD-04`).
  - WIP limit update Form Request & controller action (Admin/PM only per `OD-03`).
- **Acceptance criteria:**
  - Free movement across all 4 columns records exact `status_histories` entries; no-op moves write none.
  - `started_at`, `done_at`, and `reopened_count` obey all rules.
  - Exceeded WIP flags warning using `E-03` board scope and **never** blocks card moves.
  - Blocking enforces required reason & same-project owner; unblocking clears all 4 fields without history entries.
  - Block/unblock authorization obeys `D-09`.
- **Required automated tests / verification:**
  - Transition matrix, no-op skip, `started_at` immutability, `done_at` & `reopened_count`.
  - WIP disabled by default, exceeded warning flags without blocking move, matches `E-03` scope.
  - Block/unblock validation, clearing, independence from `status_histories`, and `D-09` role check.
  - `php artisan test` and `./vendor/bin/pint --test`.

---

#### `SF-015`: Kanban board UI, drag-and-drop status changes & WIP settings page
- **Milestone:** Week 2 — Backlog and Board
- **Labels:** `Backend`, `Frontend`, `Testing` | **Priority:** High | **Effort:** Medium (2)
- **Assignee:** Pending | **Reviewer:** Pending
- **Dependencies:** `SF-013`, `SF-014`
- **Requirement refs:** `FR-04`, `AC-04`, `OD-04`, `OD-05`, `OD-13`, `D-05`, `E-03`
- **Deferred decisions:** None (uses `D-09` decided in `SF-014`)
- **Objective:** Deliver the 4-column Kanban board UI with drag-and-drop status persistence, WIP limit warnings, working-day age badges, blocked item controls, WIP settings page, and status history partial — completing the **Week 2 checkpoint**.
- **Implementation scope:**
  - `BoardController` (index, move, block, unblock, editWip, updateWip) and `resources/views/board/index.blade.php` + WIP settings form.
  - Eager-load `['assignee', 'blockedBy', 'epic']` using `BoardTransitionService::boardItemsQuery()` (`E-03`).
  - Alpine.js drag-and-drop between `To do`, `In progress`, `Review`, `Done` (plus non-drag status select fallback).
  - Column header WIP count and highlight when exceeded; working-day age via `WorkingDayCalculator`; blocked badge + duration + reason/owner form.
  - Status history partial included in `resources/views/work-items/show.blade.php`.
- **Acceptance criteria:**
  - Board renders `To do`, `In progress`, `Review`, `Done` excluding `Epic` items (`E-03`).
  - Cards can be moved by all assigned roles; moves persist across reload.
  - Exceeded WIP highlights column visually while still allowing drops.
  - Admin/PM can update WIP limits; PO/Dev/QA receive `403`.
  - Working-day age and blocked duration display in `Asia/Phnom_Penh` Mon–Fri working days.
- **Required automated tests / verification:**
  - Board renders expected items under `Lite` / no-active-sprint / active-sprint (`E-03`) and excludes `Epic`.
  - Move endpoint works for Dev/QA/PO/PM/Admin; WIP update returns `403` for PO/Dev/QA.
  - Working-day age and WIP warning display verified in response.
  - `php artisan test` and `./vendor/bin/pint --test`.

---

### Week 3 — Sprints and Bug Reports

#### `SF-016`: Sprint snapshot schema (`sprint_items`), `SprintService` & `SprintPolicy`
- **Milestone:** Week 3 — Sprints and Bug Reports
- **Labels:** `Backend`, `Testing` | **Priority:** High | **Effort:** Large (3)
- **Assignee:** Pending | **Reviewer:** Pending
- **Dependencies:** `SF-008`, `SF-011`
- **Requirement refs:** `FR-05`, `AC-05`, `OD-02`, `OD-03`, `OD-11`, `D-03`, `D-04`, `C-01`, `E-02`
- **Deferred decisions:** **`D-14`** (relative order of multiple items returned to backlog top when deleting a `Planned` sprint), **`D-15`** (whether blank sprint goal or unassigned items on the start checklist are warnings or block starting) — resolve before coding.
- **Objective:** Build the `sprint_items` completion snapshot table, `SprintService` business rules with transaction locks, and `SprintPolicy`.
- **Implementation scope:**
  - Migration `create_sprint_items_table` per `DATABASE-DESIGN.md` §3.6 (`item_key_snapshot`, `title_snapshot`, `story_points_snapshot`, `status_at_completion`, `outcome`, nullable `moved_to_sprint_id` with `SET NULL`, unique `(sprint_id, work_item_id)`).
  - `App\Enums\SprintItemOutcome` (`completed`, `moved_to_sprint`, `returned_to_backlog`).
  - `SprintItem` model (`const UPDATED_AT = null;`), factory, and remaining typed relationships on `Sprint` and `WorkItem`.
  - `SprintPolicy`: Admin/PM only; denies `Lite` projects using `D-16` response; completed sprints read-only.
  - `App\Services\SprintService` using `DB::transaction()` + `lockForUpdate()` on `projects` row:
    - Inclusive date overlap check (`start_date <= $end && end_date >= $start`).
    - Assign/remove eligible items (`Story`, `Task`, `Bug` only; same project; `Epic` rejected).
    - Start checklist data + start validation (no second `Active` sprint, required `capacity >= 0`, `over_capacity_note` when committed points > capacity, `D-15` rule for blank goal/unassigned items).
    - Completion transaction: write `sprint_items` snapshots **first** (`C-01`), then move unfinished items (`status != Done`) to chosen eligible sprint or backlog, set `completed_at`.
    - Delete `Planned` sprint: shift existing backlog items down, return sprint items to top of backlog (`D-14`), delete sprint.
- **Acceptance criteria:**
  - Inclusive date overlap fails (e.g., end `2026-01-10` vs. start `2026-01-10`).
  - Only one `Active` sprint per project; separate projects may each have one.
  - `capacity` nullable in `Planned`, required `>= 0` on start; over-capacity requires note.
  - Completion writes immutable snapshots before moving unfinished items; completed sprints reject edits/membership changes.
  - Deleting a `Planned` sprint returns items to top of backlog (`D-14`); deleting `Active`/`Completed` is rejected.
- **Required automated tests / verification:**
  - Overlap boundary tests, single active sprint per project, multi-project active sprints.
  - Capacity nullable/required/over-capacity note tests, `Epic` rejection, `D-15` checklist test.
  - Completion snapshot accuracy (subsequent edits to item do not alter snapshot), read-only completed sprint, planned sprint deletion repositioning (`D-14`).
  - `php artisan test` and `./vendor/bin/pint --test`.

---

#### `SF-017`: Sprint CRUD, item assignment, start checklist & delete Planned sprint UI
- **Milestone:** Week 3 — Sprints and Bug Reports
- **Labels:** `Backend`, `Frontend`, `Testing` | **Priority:** High | **Effort:** Medium (2)
- **Assignee:** Pending | **Reviewer:** Pending
- **Dependencies:** `SF-012`, `SF-016`
- **Requirement refs:** `FR-05`, `AC-05`, `OD-03`, `OD-11`, `D-03`, `D-04`, `D-16`
- **Deferred decisions:** None (uses `D-14`, `D-15`, `D-16`)
- **Objective:** Deliver Sprint management pages (list, create/edit `Planned`, assign/remove items, start checklist & start action, delete `Planned` sprint).
- **Implementation scope:**
  - `SprintController` & Form Requests calling `SprintService`.
  - Blade views: sprints index (nav link hidden on `Lite`), create/edit `Planned` sprint, sprint detail with assign/unassign backlog items (`Story`/`Task`/`Bug` only), start checklist page (capacity, total story points, unassigned items, goal, `over_capacity_note`), delete `Planned` sprint button with confirmation.
- **Acceptance criteria:**
  - Admin/PM can create, edit, assign items to, start (via checklist), and delete `Planned` sprints.
  - PO/Dev/QA receive `403` on sprint management actions.
  - `Lite` project direct URL access returns the approved `D-16` response.
  - Start checklist displays capacity, total points, unassigned items, and sprint goal accurately.
- **Required automated tests / verification:**
  - Feature tests for CRUD, item assignment, start checklist/start flow, planned sprint deletion, PO/Dev/QA `403`, and `Lite` direct URL (`D-16`).
  - `php artisan test` and `./vendor/bin/pint --test`.

---

#### `SF-018`: Sprint completion UI & read-only completed sprint snapshot view
- **Milestone:** Week 3 — Sprints and Bug Reports
- **Labels:** `Backend`, `Frontend`, `Testing` | **Priority:** High | **Effort:** Small (1)
- **Assignee:** Pending | **Reviewer:** Pending
- **Dependencies:** `SF-017`
- **Requirement refs:** `FR-05`, `AC-05`, `OD-02`, `C-01`
- **Deferred decisions:** None
- **Objective:** Complete the Sprint lifecycle UI with per-item unfinished handling and read-only completed sprint snapshot views — completing the **Sprint portion of the Week 3 checkpoint**.
- **Implementation scope:**
  - Completion form listing each unfinished item (`status != Done`) with destination selector (eligible `Planned` sprint or backlog; defaults to backlog if none exist).
  - Read-only completed sprint view rendering strictly from `$sprint->sprintItems()->orderBy('item_key_snapshot')->get()`.
  - Hide edit/assign/delete/start controls on `Completed` sprints (backed by `SprintPolicy`).
- **Acceptance criteria:**
  - PM/Admin can complete an `Active` sprint and choose next sprint or backlog per unfinished item.
  - If no eligible next sprint exists, unfinished items return to backlog.
  - Completed sprint view displays snapshot key, title, story points, status at completion, and outcome.
  - Completed sprint endpoints reject edits and membership changes.
- **Required automated tests / verification:**
  - End-to-end completion with mix of `Done` and unfinished items (moved to next sprint + returned to backlog).
  - Snapshot remains unchanged after item title/points edited later.
  - Completed sprint rejects update/add/remove/delete actions.
  - `php artisan test` and `./vendor/bin/pint --test`.

---

#### `SF-019`: Bug details schema, notifications table, `BugReportService` & notification class
- **Milestone:** Week 3 — Sprints and Bug Reports
- **Labels:** `Backend`, `Testing` | **Priority:** High | **Effort:** Medium (2)
- **Assignee:** Pending | **Reviewer:** Pending
- **Dependencies:** `SF-010`, `SF-011`
- **Requirement refs:** `FR-06`, `AC-06`, `OD-01`, `OD-05`, `OD-10`, `D-06`, `C-02`, `C-04`
- **Deferred decisions:** **`D-07`** (handling missing `related_item_id` developer or missing PM/PO recipients when reporting an `S1` bug) — resolve before coding.
- **Objective:** Create `bug_details` and Laravel's `notifications` table, `BugSeverity` enum, `BugReportedNotification`, and atomic severity-based routing service.
- **Implementation scope:**
  - Migrations: `create_bug_details_table` per `DATABASE-DESIGN.md` §3.7 (unique 1:1 `work_item_id`, 5 `NOT NULL` core fields per `C-02`/`D-12`, `related_item_id` `RESTRICT`, `plan_by_date`, `needs_triage`) and `create_notifications_table` (`php artisan make:notifications-table`).
  - `App\Enums\BugSeverity` (`s1`, `s2`, `s3`, `s4`), `BugDetail` model/factory, relationships on `WorkItem`.
  - `App\Notifications\BugReportedNotification` using **`['database']` channel only** (`OD-10`).
  - `App\Services\BugReportService`:
    - `previewRecipients(Project $project, BugSeverity $severity, ?WorkItem $relatedItem)`: returns deduplicated intended recipients.
    - `report()`: atomic transaction allocating key via `WorkItemKeyGenerator`, inserting `work_items` (`type = 'bug'`) + `bug_details`, applying routing:
      - `S1` → active sprint if one exists, else top of project backlog (no auto-sprint per `OD-01`); notify PM, PO, and related item's developer immediately (handling missing recipients per `D-07`).
      - `S2` → `plan_by_date` = +1 working day via `WorkingDayCalculator`; notify/flag PM and PO.
      - `S3`/`S4` → top of backlog with `needs_triage = true`.
- **Acceptance criteria:**
  - Every `Bug` is created atomically with its `bug_details` row; rollback occurs if either insert fails.
  - `S1` routes to active sprint (or top of backlog if none) and sends deduplicated DB notifications.
  - `S2` computes `plan_by_date` using Mon–Fri `Asia/Phnom_Penh` working days.
  - `S3`/`S4` land at top of backlog with `needs_triage = true`.
  - Only database notification channel is used (`OD-10`).
- **Required automated tests / verification:**
  - `S1` with active sprint, `S1` without active sprint, `S1` missing-recipient handling (`D-07`), deduplication.
  - `S2` `plan_by_date` (incl. Friday → Monday) & PM/PO notification.
  - `S3`/`S4` top-of-backlog placement & `needs_triage = true`.
  - Cross-project `related_item_id` rejected; notification channel is `database` only.
  - `php artisan test` and `./vendor/bin/pint --test`.

---

#### `SF-020`: Bug report UI, recipient preview, triage/deadline badges & notification inbox
- **Milestone:** Week 3 — Sprints and Bug Reports
- **Labels:** `Backend`, `Frontend`, `Testing` | **Priority:** High | **Effort:** Medium (2)
- **Assignee:** Pending | **Reviewer:** Pending
- **Dependencies:** `SF-012`, `SF-019`
- **Requirement refs:** `FR-06`, `AC-06`, `OD-01`, `OD-10`, `D-06`, `C-02`
- **Deferred decisions:** None (uses `D-07` decided in `SF-019`)
- **Objective:** Deliver the Bug Report submission form with pre-submission recipient preview, visual `Needs triage` / `S2` deadline badges, bug details partial, and database notification inbox — completing the **Bug portion of the Week 3 checkpoint**.
- **Implementation scope:**
  - `BugReportController`, `StoreBugReportRequest` (5 required fields + optional same-project `related_item_id`), and `NotificationController` (index, mark as read).
  - Bug Report Blade view accessible from Backlog ("Report Bug") and project nav; shows intended recipients **before** submission (updating by severity and related item).
  - `S2` `plan_by_date` badge & `S3`/`S4` `Needs triage` label on backlog/board/detail; bug details partial in `resources/views/work-items/show.blade.php`.
  - Simple notification count badge + inbox page in shared layout.
- **Acceptance criteria:**
  - All 5 roles on assigned projects can report bugs; unassigned users receive `403`.
  - Intended notification recipients are visible before submitting.
  - Required bug fields (`severity`, `environment`, `steps_to_reproduce`, `expected_result`, `actual_result`) fail validation when blank.
  - `Needs triage` label renders for `S3`/`S4`; `plan_by_date` renders for `S2`.
  - Recipients can view and mark database notifications as read.
- **Required automated tests / verification:**
  - Feature tests for form validation, recipient preview rendering, unassigned `403`, badge rendering, and notification inbox/mark-as-read.
  - `php artisan test` and `./vendor/bin/pint --test`.

---

### Week 4 — Extensions and Final Submission

#### `SF-021`: Attention Feed service & per-project view *(start late Week 3)*
- **Milestone:** Week 4 — Extensions and Final Submission *(begin development in late Week 3 once `SF-014` & `SF-019` merge, per `E-06`)*
- **Labels:** `Enhancement`, `Backend`, `Frontend`, `Testing` | **Priority:** Medium | **Effort:** Small (1)
- **Assignee:** Pending | **Reviewer:** Pending
- **Dependencies:** `SF-010`, `SF-014`, `SF-019`
- **Requirement refs:** `FR-07`, `AC-07`, `OD-05`, `OD-12`, `E-03`, `E-06`
- **Deferred decisions:** **`D-13`** (exact urgency sort order within the Attention Feed) — resolve before coding.
- **Objective:** Implement Extension #1 — a calculated, per-project Attention Feed showing urgent warnings with no extra database table or background engine.
- **Implementation scope:**
  - `App\Services\AttentionFeedService` computing per project on read (`DATABASE-DESIGN.md` §9, `E-03`):
    1. Items blocked **> 3 working days** (via `WorkingDayCalculator`).
    2. Exceeded WIP limits (using `BoardTransitionService::wipStatus()` matching `E-03` board scope).
    3. Open `S1` bugs (`type = 'bug'`, `severity = 's1'`, `status != 'done'`).
  - Sort most urgent first according to `D-13`.
  - `AttentionFeedController`, Blade view (`resources/views/attention-feed/index.blade.php`), and sidebar link.
- **Acceptance criteria:**
  - Scoped per project; visible to all authorized project members; unassigned users receive `403`.
  - Displays all 3 warning types ordered per `D-13`.
  - Unblocking an item, resolving WIP violation, or closing an `S1` bug removes the warning immediately.
  - Uses zero extra tables, caches, or background jobs.
- **Required automated tests / verification:**
  - Blocked `<= 3` working days excluded vs. `> 3` included (accounting for weekends).
  - WIP exceeded included and disappears when resolved (`E-03` scope).
  - Open `S1` bug included; closed `S1` bug and `S2`–`S4` bugs excluded.
  - Project scoping (`403` for unassigned) and `D-13` ordering verified.
  - `php artisan test` and `./vendor/bin/pint --test`.

---

#### `SF-022`: Time Logging schema, model, `TimeEntryPolicy` & CRUD
- **Milestone:** Week 4 — Extensions and Final Submission
- **Labels:** `Enhancement`, `Backend`, `Testing` | **Priority:** Medium | **Effort:** Medium (2)
- **Assignee:** Pending | **Reviewer:** Pending
- **Dependencies:** `SF-011`
- **Requirement refs:** `FR-08`, `AC-08`, `OD-03`, `OD-09`, `D-02`
- **Deferred decisions:** None
- **Objective:** Implement Extension #2 backend — user-owned `time_entries` schema, `TimeEntryPolicy`, CRUD endpoints, and integer-minutes formatting helper (separate from `story_points`).
- **Implementation scope:**
  - Migration `create_time_entries_table` per `DATABASE-DESIGN.md` §3.9 (`minutes` unsigned int, `logged_date`, optional `note`, `RESTRICT` FKs).
  - `TimeEntry` model, factory, and relationships on `WorkItem` and `User`.
  - `TimeEntryPolicy`: authorized project members view project entries; users create/edit/delete **only their own** entries; HTTP `403` when modifying another user's entry.
  - `StoreTimeEntryRequest` / `UpdateTimeEntryRequest` (`minutes` integer `>= 1`, `logged_date`, optional `note`), `TimeEntryController` (store, update, destroy).
  - Small formatting helper converting integer minutes to hours and minutes (e.g., `90` → `1h 30m`).
- **Acceptance criteria:**
  - Authorized project members can create, edit, and delete their own time entries.
  - Missing, zero, or negative `minutes` fail validation.
  - Editing or deleting another user's entry returns HTTP `403`.
  - Unassigned users receive HTTP `403`.
- **Required automated tests / verification:**
  - Create/update/delete own entry; `403` on modifying/deleting another user's entry; `403` on unassigned project.
  - Validation failures for `0`, `-5`, missing `minutes`, missing `logged_date`.
  - Hours/minutes formatter unit test.
  - `php artisan test` and `./vendor/bin/pint --test`.

---

#### `SF-023`: Time Logging UI & logged vs. estimated comparison
- **Milestone:** Week 4 — Extensions and Final Submission
- **Labels:** `Enhancement`, `Frontend`, `Testing` | **Priority:** Medium | **Effort:** Small (1)
- **Assignee:** Pending | **Reviewer:** Pending
- **Dependencies:** `SF-012`, `SF-022`
- **Requirement refs:** `FR-08`, `AC-08`, `OD-09`, `D-02`
- **Deferred decisions:** **`D-11`** (exact UI locations displaying logged vs. estimated time: detail page, board card, sprint view) — resolve before coding.
- **Objective:** Deliver time entry forms, project time-entry view, and hours-and-minutes comparison of logged time against `estimated_minutes`.
- **Implementation scope:**
  - Time entry partial in `resources/views/work-items/show.blade.php` (log form, edit/delete buttons shown only for own entries, total logged vs. estimated in hours/minutes).
  - Project time log summary page with eager-loaded `with(['workItem', 'user'])`.
  - Any board card / sprint view comparison display approved in **`D-11`** (using `withSum('timeEntries', 'minutes')` to prevent N+1 queries).
- **Acceptance criteria:**
  - Authorized project members can view project entries and manage only their own.
  - Logged vs. estimated time renders clearly in hours and minutes (kept separate from `story_points`).
  - Locations match the approved `D-11` decision.
- **Required automated tests / verification:**
  - Logged total aggregates across multiple entries and users, displays in hours/minutes alongside `estimated_minutes`.
  - Handles `null` `estimated_minutes` cleanly.
  - `php artisan test` and `./vendor/bin/pint --test`.

---

#### `SF-024`: Demo seed data (`DatabaseSeeder`) & automated test suite audit (≥ 25 tests)
- **Milestone:** Week 4 — Extensions and Final Submission
- **Labels:** `Testing`, `Backend` | **Priority:** High | **Effort:** Medium (2)
- **Assignee:** Pending | **Reviewer:** Pending
- **Dependencies:** `SF-018`, `SF-020`, `SF-021`, `SF-023`
- **Requirement refs:** `FR-01`–`FR-08`, `OD-14`, Tech Req #9–#11
- **Deferred decisions:** None
- **Objective:** Provide deterministic demo seed data for presentation/QA and verify the repository has **at least 25 meaningful passing automated business-rule tests** (excluding the 2 default Laravel example tests).
- **Implementation scope:**
  - Update `DatabaseSeeder` to call `DemoUserSeeder` plus realistic sample data: one `Lite`, one `Standard`, and one `Formal` project, assigned members, Epics/Stories/Tasks, `Planned` + `Active` + `Completed` (with `sprint_items` snapshots) sprints, `S1`–`S4` bugs + database notifications, one item blocked > 3 working days, one WIP-exceeded column example, and sample `time_entries`.
  - Audit existing test suite against all 32 planned scenarios in `DEVELOPMENT-PLAN.md` §9; add any missing tests.
  - Use placeholder non-production credentials only (`OD-14`).
- **Acceptance criteria:**
  - `php artisan db:seed` populates all demo scenarios cleanly without errors.
  - `php artisan test` passes with **≥ 25 meaningful business-rule tests** (not counting `ExampleTest`).
  - `./vendor/bin/pint --test` passes.
- **Required automated tests / verification:**
  - Seeder smoke test verifying expected counts/states across all demo projects, sprints, bugs, and time entries.
  - Full `php artisan test` output audited and recorded.
  - `./vendor/bin/pint --test`.

---

#### `SF-025`: MySQL 8.4 verification & cross-module bug fixes
- **Milestone:** Week 4 — Extensions and Final Submission
- **Labels:** `Bug`, `Backend`, `Testing` | **Priority:** High | **Effort:** Medium (2)
- **Assignee:** Pending | **Reviewer:** Pending
- **Dependencies:** `SF-024`
- **Requirement refs:** Tech Req #1, #8, #11, `DATABASE-DESIGN.md` §7–§8
- **Deferred decisions:** None
- **Objective:** Execute the MySQL 8.4 manual integration and concurrency checklist and fix any defects discovered during cross-role exploratory QA.
- **Implementation scope:**
  - Run all migrations and `DatabaseSeeder` against Docker MySQL 8.4.
  - Verify `lockForUpdate()` concurrent item key generation, concurrent sprint activation/overlap protection, FK `RESTRICT`/`CASCADE`/`SET NULL`, `notifications` JSON payloads, N+1 query inspection on Backlog/Board, and `Asia/Phnom_Penh` date handling.
  - Fix confirmed bugs with regression tests.
- **Acceptance criteria:**
  - All 7 MySQL checks in `DEVELOPMENT-PLAN.md` §9 pass and are recorded in the PR.
  - Exploratory QA across all 5 demo roles finds no unresolved critical/blocking bugs.
  - Regression tests added for any bug fixed; `php artisan test` and `./vendor/bin/pint --test` pass.
- **Required automated tests / verification:**
  - Documented MySQL 8.4 verification results (with explicit human approval before any destructive local DB reset).
  - `php artisan test` and `./vendor/bin/pint --test`.

---

#### `SF-026`: Installation docs, submission readiness audit & final demo prep
- **Milestone:** Week 4 — Extensions and Final Submission
- **Labels:** `Documentation` | **Priority:** High | **Effort:** Small (1)
- **Assignee:** Pending | **Reviewer:** Pending
- **Dependencies:** `SF-025`
- **Requirement refs:** Tech Req #13–#16, `PROJECT-PROPOSAL.md`, `DEVELOPMENT-PLAN.md` §11
- **Deferred decisions:** None
- **Objective:** Finalize `README.md`, audit every final submission requirement, prepare a concise demo walkthrough script, and leave the repo ready for the team to tag `v1.0-submission`.
- **Implementation scope:**
  - Update `README.md` with complete installation steps, Docker MySQL instructions, `DemoUserSeeder` placeholder accounts table, test/Pint commands, and feature summary.
  - Verify `DEVELOPMENT-PLAN.md` §11 final submission checklist (tests ≥ 25, Pint, MySQL results, AI log ≥ 3 actual entries/person/week, retrospectives `sprint-01.md`–`sprint-04.md`, PR review history, `.env` hygiene).
  - Prepare short demo script covering Week 1–4 checkpoints and both extensions.
  - Do **not** create the `v1.0-submission` tag automatically (human action).
- **Acceptance criteria:**
  - `README.md` accurately guides a fresh setup from clone to running demo.
  - Every submission checklist item is verified honestly (gaps flagged, nothing fabricated).
  - Demo script covers all 5 roles, profile suggestion, backlog DnD, Kanban board, sprint lifecycle, bug routing, Attention Feed, and Time Logging.
- **Required automated tests / verification:**
  - `git check-ignore .env`, `git ls-files .env`, secret scan, `git diff --check`.
  - `php artisan test` and `./vendor/bin/pint --test`.
  - Final human review before manually creating `v1.0-submission`.

---

## 4. Deferred Decision Mapping (`D-07`–`D-11`, `D-13`–`D-16`)

All Checkpoint B–D resolved decisions (`OD-01`–`OD-14`, `D-01`–`D-06`, `D-12`/`C-02`, `D-17`/`C-03`, `C-01`, `C-04`, `C-05`) are preserved. Resolve each remaining deferred item **before** coding its mapped ticket:

| ID | Module | Decision Required | Mapped Ticket |
|---|---|---|---|
| `D-07` | `FR-06` | Missing `related_item_id` developer or missing PM/PO recipients when reporting an `S1` bug | `SF-019` |
| `D-08` | `FR-04` / `FR-07` | Working-day rounding rules & weekend start timestamp handling (`Asia/Phnom_Penh`, Mon–Fri) | `SF-010` |
| `D-09` | `FR-04` | Confirming which roles may block/unblock board cards | `SF-014` |
| `D-10` | `FR-02` | Whether PO, Developer, and QA can view assigned `Draft` projects or only `Active` projects | `SF-008` |
| `D-11` | `FR-08` | Exact UI locations displaying logged vs. estimated time | `SF-023` |
| `D-13` | `FR-07` | Exact urgency sort order within the Attention Feed | `SF-021` |
| `D-14` | `FR-05` | Relative ordering of multiple items returned to backlog top when deleting a `Planned` sprint | `SF-016` |
| `D-15` | `FR-05` | Whether blank sprint goal or unassigned items on the start checklist are warnings or block starting | `SF-016` |
| `D-16` | `FR-02` | Exact HTTP response (`403` vs. `404`) for direct URL access to Sprints on a `Lite` project | `SF-008` |

---

## 5. Requirements Traceability Matrix

| Requirement | Covering Ticket(s) |
|---|---|
| `FR-01` Authentication, users & authorization | `SF-006`, `SF-007`, `SF-008`, `SF-009`, `SF-024` |
| `FR-02` Project management & profile suggestions | `SF-008`, `SF-009`, `SF-024` |
| `FR-03` Backlog management & reordering | `SF-011`, `SF-012`, `SF-013`, `SF-024` |
| `FR-04` Kanban board, WIP, age & blocking | `SF-010`, `SF-011`, `SF-014`, `SF-015`, `SF-024` |
| `FR-05` Sprint lifecycle & completion snapshots | `SF-011` *(stub)*, `SF-016`, `SF-017`, `SF-018`, `SF-024` |
| `FR-06` Bug reporting, routing & DB notifications | `SF-010`, `SF-019`, `SF-020`, `SF-024` |
| `FR-07` Extension 1: Attention Feed | `SF-010`, `SF-014`, `SF-019`, `SF-021`, `SF-024` |
| `FR-08` Extension 2: Time Logging | `SF-022`, `SF-023`, `SF-024` |
| Technical quality, MySQL checks & final submission | `SF-024`, `SF-025`, `SF-026` |
