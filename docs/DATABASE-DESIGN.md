# SprintFlow Database Design

- **Ticket:** `SF-004` (`PROMPT-003`)
- **Branch:** `feature/SF-004-database-design`
- **Checkpoint:** D — Database Design Approved
- **Related documents:** [Requirements baseline](REQUIREMENTS.md), [Entity Relationship Diagram](ERD.md), [Project proposal](PROJECT-PROPOSAL.md), [Contributor guidelines](../AGENTS.md), [AI session log](AI-LOG.md)
- **Scope:** Design and documentation only. No migrations, models, controllers, services, or frontend code exist yet.

---

## 1. Design Overview

SprintFlow uses a simple relational schema designed for a five-student, four-week Laravel 13 monolith running on **MySQL 8.4 LTS** (development) and **in-memory SQLite** (automated tests).

Key design principles:

- **Standard Laravel conventions:** snake_case plural table names, `id` (`BIGINT UNSIGNED`) primary keys, `_id` foreign keys, `timestamps()` where appropriate, and Eloquent relationships instead of manual joins.
- **PHP backed Enums over lookup tables:** fixed sets (`role`, `criticality`, `profile`, `status`, `type`, `priority`, `severity`, `outcome`) are stored as indexed `VARCHAR` columns and cast to PHP backed enums on models.
- **Calculated extensions, zero extra engines:** Attention Feed warnings are queried on demand (no warning table or background engine); Time Logging sums are aggregated with Eloquent `withSum()`.
- **Minimal historical snapshot:** `sprint_items` preserves read-only completed sprint history (`C-01`), avoiding event sourcing or a generic audit framework.
- **No soft deletes or recycle bin:** work item deletion is disabled in the initial application (`D-17` / `C-03`), and historical references use `restrictOnDelete()`.

### Timezone and Date Handling

- Application timezone: **`Asia/Phnom_Penh`** (`OD-05`).
- Working days: Monday–Friday, excluding Saturdays and Sundays, with **no public holiday calendar** (`OD-05`).
- Date-only columns (`sprints.start_date`, `sprints.end_date`, `bug_details.plan_by_date`, `time_entries.logged_date`) use SQL `DATE`.
- Moment-in-time columns use SQL `TIMESTAMP`.

---

## 2. Final Table List

### Business Tables (9)

| # | Table | Purpose |
|---|---|---|
| 1 | `users` | Admin-managed user accounts and global fixed role (`role`). Extends Laravel's existing `users` table via a **new** migration (do not edit `0001_01_01_000000_create_users_table.php`). |
| 2 | `projects` | Project details, profile suggestion inputs, selected/suggested profile, `Draft`/`Active` status, per-column nullable WIP limits, and persistent sequential item counter. |
| 3 | `project_members` | Pivot linking users to assigned projects for project-scoped authorization and identifying assigned PMs/POs. |
| 4 | `sprints` | Project sprints with `Planned`, `Active`, and `Completed` states, dates, capacity, and over-capacity note. |
| 5 | `work_items` | Shared table for `Epic`, `Story`, `Task`, and `Bug` items: keys, backlog ordering, estimation, board status timestamps, reopen counter, and current blocking fields. |
| 6 | `sprint_items` | Append-only completion snapshot preserving completed sprint membership and item values at completion (`C-01`). |
| 7 | `bug_details` | One-to-one bug report details for `work_items` where `type = 'bug'` (`C-04`). |
| 8 | `status_histories` | Append-only log of actual Kanban column transitions (`from_status` → `to_status`). |
| 9 | `time_entries` | User-owned logged time entries in positive integer minutes (`D-02`). |

### Laravel Notification Table (1 — Framework)

| Table | Purpose |
|---|---|
| `notifications` | Standard Laravel database notifications table (`php artisan make:notifications-table`) used for `FR-06` bug notifications (`OD-10`). Columns: `id` (`uuid` PK), `type` (`string`), `notifiable_type` (`string`), `notifiable_id` (`unsignedBigInteger`), `data` (`text`), `read_at` (`timestamp`, nullable), `created_at`, `updated_at`. Indexed on `(notifiable_type, notifiable_id)`. |

### Existing Laravel Infrastructure Tables (Retained, Non-Business)

Created by existing merged migrations (`0001_01_01_000000`–`0001_01_01_000002`); leave unchanged:

- `password_reset_tokens` (retained in baseline migration; **unused** because password reset is out of scope per `OD-14`)
- `sessions`
- `cache`, `cache_locks`
- `jobs`, `job_batches`, `failed_jobs`

No lookup tables, no Attention Feed table, and no block-history table (`D-05`) are created.

---

## 3. Data Dictionary (Business Tables)

> All `id` columns are `BIGINT UNSIGNED AUTO_INCREMENT` primary keys (Laravel `$table->id()`). All `foreignId()` columns are `BIGINT UNSIGNED`. Enum strings are backed by PHP enums listed in Section 4.

### 3.1 `users`

**Purpose:** Authenticated accounts managed solely by Admin (`OD-14`), with one fixed global role (`OD-03`).

**Migration strategy:** Add `role` via a new migration (`add_role_to_users_table`); do **not** edit the merged baseline migration.

| Column | Type | Nullable | Default | Constraints / Notes |
|---|---|---|---|---|
| `id` | `bigint unsigned` | No | auto | PK (existing) |
| `name` | `varchar(255)` | No | — | Existing |
| `email` | `varchar(255)` | No | — | Unique (existing) |
| `email_verified_at` | `timestamp` | Yes | `null` | Existing; **unused** per `OD-14` |
| `password` | `varchar(255)` | No | — | Hashed (existing) |
| `role` | `varchar(32)` | No | `'developer'` | **New column.** `UserRole` enum; indexed for role filtering |
| `remember_token` | `varchar(100)` | Yes | `null` | Existing |
| `created_at` | `timestamp` | Yes | `null` | Existing |
| `updated_at` | `timestamp` | Yes | `null` | Existing |

- **Unique constraints:** `email`
- **Indexes:** `role`
- **Eloquent relationships:** `projects()` (`belongsToMany` via `project_members`), `createdProjects()` (`hasMany` `Project`, `created_by`), `assignedWorkItems()` (`hasMany` `WorkItem`, `assignee_id`), `createdWorkItems()` (`hasMany` `WorkItem`, `created_by`), `blockedWorkItems()` (`hasMany` `WorkItem`, `blocked_by_user_id`), `statusHistories()` (`hasMany` `StatusHistory`, `changed_by_user_id`), `timeEntries()` (`hasMany` `TimeEntry`), `notifications()` (via `Notifiable` trait).

---

### 3.2 `projects`

**Purpose:** Stores project metadata, profile suggestion inputs, locked/overridden profile, `Draft`/`Active` status, per-column WIP limits, and the persistent sequential item counter.

| Column | Type | Nullable | Default | Constraints / Notes |
|---|---|---|---|---|
| `id` | `bigint unsigned` | No | auto | PK |
| `key` | `varchar(20)` | No | — | Unique; uppercase prefix (e.g., `SF`). **Locked after first work item is created** (`C-05`). |
| `name` | `varchar(120)` | No | — | — |
| `objective` | `text` | No | — | — |
| `team_size` | `smallint unsigned` | No | — | Validated `>= 1` |
| `duration_weeks` | `smallint unsigned` | No | — | Validated `>= 1` |
| `external_customer` | `boolean` | No | `false` | Profile rule input |
| `contract` | `boolean` | No | `false` | Profile rule input |
| `criticality` | `varchar(20)` | No | — | `ProjectCriticality` enum |
| `suggested_profile` | `varchar(20)` | No | — | `ProjectProfile` enum; stored alongside `profile` (`C-05`) |
| `profile` | `varchar(20)` | No | — | `ProjectProfile` enum; overridable while `draft`, locked once `active` (`OD-06`) |
| `status` | `varchar(20)` | No | `'draft'` | `ProjectStatus` enum (`draft`, `active`) |
| `wip_limit_todo` | `smallint unsigned` | Yes | `null` | `null` = disabled (`OD-04`); validated `>= 1` when set |
| `wip_limit_in_progress` | `smallint unsigned` | Yes | `null` | `null` = disabled (`OD-04`) |
| `wip_limit_review` | `smallint unsigned` | Yes | `null` | `null` = disabled (`OD-04`) |
| `wip_limit_done` | `smallint unsigned` | Yes | `null` | `null` = disabled (`OD-04`) |
| `next_item_number` | `int unsigned` | No | `1` | Monotonic per-project counter (`D-04`); never decremented |
| `created_by` | `bigint unsigned` | No | — | FK → `users.id` (`RESTRICT`) |
| `created_at` | `timestamp` | Yes | `null` | — |
| `updated_at` | `timestamp` | Yes | `null` | — |

- **Unique constraints:** `key`
- **Indexes:** `status`, `created_by` (FK index)
- **Foreign key deletion rules:** `created_by` → `restrictOnDelete()`.
- **Note on overrides:** An override exists when `profile !== suggested_profile`; no extra reason or audit table is needed (`FR-02`). When a PM creates a project, add the creator to `project_members` inside the same transaction so the PM immediately has project access.
- **Eloquent relationships:** `creator()` (`belongsTo` `User`, `created_by`), `members()` (`belongsToMany` `User` via `project_members`), `sprints()` (`hasMany` `Sprint`), `workItems()` (`hasMany` `WorkItem`).

---

### 3.3 `project_members`

**Purpose:** Links users to projects they can access. Uses the user's global `users.role` (`C-05`); **no** role column on this pivot.

| Column | Type | Nullable | Default | Constraints / Notes |
|---|---|---|---|---|
| `id` | `bigint unsigned` | No | auto | PK |
| `project_id` | `bigint unsigned` | No | — | FK → `projects.id` (`CASCADE`) |
| `user_id` | `bigint unsigned` | No | — | FK → `users.id` (`CASCADE`) |
| `created_at` | `timestamp` | Yes | `null` | — |
| `updated_at` | `timestamp` | Yes | `null` | — |

- **Unique constraints:** `unique(['project_id', 'user_id'])` (prevents duplicate memberships)
- **Indexes:** `user_id` (supports "projects assigned to this user" queries; `project_id` is leading column of the unique index)
- **Foreign key deletion rules:** `project_id` → `cascadeOnDelete()`, `user_id` → `cascadeOnDelete()`.
- **Identifying PMs and POs for bug notifications (`FR-06`):** Query `$project->members()->where('role', UserRole::ProjectManager)->get()` and `UserRole::ProductOwner` (deduplicated with `related_item_id`'s assignee when notifying). Missing-recipient handling remains deferred (`D-07`).
- **Eloquent relationships:** `project()` (`belongsTo` `Project`), `user()` (`belongsTo` `User`).

---

### 3.4 `sprints`

**Purpose:** Stores time-boxed sprints within a project (`FR-05`). Hidden in the UI for `Lite` projects (`FR-02`).

| Column | Type | Nullable | Default | Constraints / Notes |
|---|---|---|---|---|
| `id` | `bigint unsigned` | No | auto | PK |
| `project_id` | `bigint unsigned` | No | — | FK → `projects.id` (`RESTRICT`) |
| `name` | `varchar(120)` | No | — | — |
| `goal` | `text` | Yes | `null` | Blank-goal rule on start is deferred (`D-15`) |
| `start_date` | `date` | No | — | Inclusive start boundary (`OD-11`) |
| `end_date` | `date` | No | — | Inclusive end boundary; validated `>= start_date` |
| `status` | `varchar(20)` | No | `'planned'` | `SprintStatus` enum (`planned`, `active`, `completed`) |
| `capacity` | `int unsigned` | Yes | `null` | Nullable while `planned`; **required** `>= 0` on start (`D-03`) |
| `over_capacity_note` | `text` | Yes | `null` | Required on start when committed story points `> capacity` |
| `started_at` | `timestamp` | Yes | `null` | Set when moving `planned` → `active` |
| `completed_at` | `timestamp` | Yes | `null` | Set when moving `active` → `completed` |
| `created_at` | `timestamp` | Yes | `null` | — |
| `updated_at` | `timestamp` | Yes | `null` | — |

- **Unique constraints:** none (one-active-sprint and inclusive date-overlap rules are enforced in a transaction; see Section 7).
- **Indexes:** `index(['project_id', 'status'])`, `index(['project_id', 'start_date', 'end_date'])`.
- **Foreign key deletion rules:** `project_id` → `restrictOnDelete()`.
- **Eloquent relationships:** `project()` (`belongsTo` `Project`), `workItems()` (`hasMany` `WorkItem`, `sprint_id` — current items), `sprintItems()` (`hasMany` `SprintItem`, `sprint_id` — completed snapshots), `movedInSnapshots()` (`hasMany` `SprintItem`, `moved_to_sprint_id`).

---

### 3.5 `work_items`

**Purpose:** Shared entity for `Epic`, `Story`, `Task`, and `Bug` items (`FR-03`), holding backlog order, estimation, current sprint assignment, board status lifecycle timestamps, and current blocking fields (`D-05`).

| Column | Type | Nullable | Default | Constraints / Notes |
|---|---|---|---|---|
| `id` | `bigint unsigned` | No | auto | PK |
| `project_id` | `bigint unsigned` | No | — | FK → `projects.id` (`RESTRICT`) |
| `epic_id` | `bigint unsigned` | Yes | `null` | FK → `work_items.id` (`RESTRICT`); optional parent `Epic` in same project (`D-04`) |
| `sprint_id` | `bigint unsigned` | Yes | `null` | FK → `sprints.id` (`NULL`); **current** sprint only (`null` = backlog). Must be `null` for `Epic`. |
| `assignee_id` | `bigint unsigned` | Yes | `null` | FK → `users.id` (`NULL`); must be a project member |
| `created_by` | `bigint unsigned` | No | — | FK → `users.id` (`RESTRICT`) |
| `item_number` | `int unsigned` | No | — | Allocated from `projects.next_item_number` (`D-04`) |
| `item_key` | `varchar(32)` | No | — | Formatted `"{project.key}-{item_number}"` (e.g., `SF-1`) |
| `type` | `varchar(20)` | No | — | `WorkItemType` enum (`epic`, `story`, `task`, `bug`) |
| `title` | `varchar(200)` | No | — | — |
| `description` | `text` | Yes | `null` | — |
| `acceptance_criteria` | `text` | Yes | `null` | — |
| `story_points` | `int unsigned` | No | `0` | Non-negative integer (`D-03`) |
| `priority` | `varchar(20)` | No | `'medium'` | `WorkItemPriority` enum (`low`, `medium`, `high`, `critical`) (`D-01`) |
| `status` | `varchar(20)` | No | `'todo'` | `WorkItemStatus` enum (`todo`, `in_progress`, `review`, `done`) |
| `position` | `int unsigned` | No | `0` | Persistent ascending integer backlog order (`OD-08`) |
| `estimated_minutes` | `int unsigned` | Yes | `null` | Separate from `story_points` (`OD-09`, `D-03`) |
| `started_at` | `timestamp` | Yes | `null` | Set on **first** transition to `in_progress`; never overwritten |
| `done_at` | `timestamp` | Yes | `null` | Set on transition to `done`; cleared when leaving `done` |
| `reopened_count` | `int unsigned` | No | `0` | Incremented when moving out of `done` |
| `status_changed_at` | `timestamp` | No | `CURRENT_TIMESTAMP` | Entry time of current status; used to compute working-day age on read |
| `is_blocked` | `boolean` | No | `false` | Current block state (`D-05`) |
| `blocked_reason` | `text` | Yes | `null` | Required when `is_blocked = true`; cleared on unblock |
| `blocked_by_user_id` | `bigint unsigned` | Yes | `null` | FK → `users.id` (`RESTRICT`); responsible block owner, required when blocked |
| `blocked_at` | `timestamp` | Yes | `null` | Set when blocked; cleared on unblock; used for working-day blocked duration |
| `created_at` | `timestamp` | Yes | `null` | — |
| `updated_at` | `timestamp` | Yes | `null` | — |

- **Unique constraints:** `unique(['project_id', 'item_number'])`, `unique(['project_id', 'item_key'])`.
- **Indexes:**
  - `index(['project_id', 'sprint_id', 'position'])` — ordered backlog (`sprint_id IS NULL`) and sprint item lists
  - `index(['project_id', 'type', 'status'])` — Kanban board filtering (`type != 'epic'`) and open `S1` bug check
  - `index(['project_id', 'is_blocked', 'blocked_at'])` — Attention Feed blocked > 3 working days check
  - Single-column FK indexes on `epic_id`, `sprint_id`, `assignee_id`, `created_by`, `blocked_by_user_id`
- **Foreign key deletion rules:** `project_id`, `epic_id`, `created_by`, `blocked_by_user_id` → `restrictOnDelete()`; `sprint_id`, `assignee_id` → `nullOnDelete()`.
- **Eloquent relationships:** `project()` (`belongsTo` `Project`), `epic()` (`belongsTo` `WorkItem`, `epic_id`), `children()` (`hasMany` `WorkItem`, `epic_id`), `sprint()` (`belongsTo` `Sprint`), `sprintItems()` (`hasMany` `SprintItem`), `assignee()` (`belongsTo` `User`, `assignee_id`), `creator()` (`belongsTo` `User`, `created_by`), `blockedBy()` (`belongsTo` `User`, `blocked_by_user_id`), `bugDetail()` (`hasOne` `BugDetail`), `relatedBugs()` (`hasMany` `BugDetail`, `related_item_id`), `statusHistories()` (`hasMany` `StatusHistory`), `timeEntries()` (`hasMany` `TimeEntry`).

---

### 3.6 `sprint_items`

**Purpose:** Minimal append-only snapshot written inside the sprint-completion transaction to preserve read-only historical membership and item state at completion (`C-01`).

| Column | Type | Nullable | Default | Constraints / Notes |
|---|---|---|---|---|
| `id` | `bigint unsigned` | No | auto | PK |
| `sprint_id` | `bigint unsigned` | No | — | FK → `sprints.id` (`RESTRICT`); completed sprint |
| `work_item_id` | `bigint unsigned` | No | — | FK → `work_items.id` (`RESTRICT`) |
| `item_key_snapshot` | `varchar(32)` | No | — | Copy of `work_items.item_key` at completion |
| `title_snapshot` | `varchar(200)` | No | — | Copy of `work_items.title` at completion |
| `story_points_snapshot` | `int unsigned` | No | — | Copy of `work_items.story_points` at completion |
| `status_at_completion` | `varchar(20)` | No | — | `WorkItemStatus` enum at completion |
| `outcome` | `varchar(32)` | No | — | `SprintItemOutcome` enum (`completed`, `moved_to_sprint`, `returned_to_backlog`) |
| `moved_to_sprint_id` | `bigint unsigned` | Yes | `null` | FK → `sprints.id` (`NULL`); set when `outcome = 'moved_to_sprint'` |
| `created_at` | `timestamp` | No | `CURRENT_TIMESTAMP` | Append-only snapshot timestamp (no `updated_at`) |

- **Unique constraints:** `unique(['sprint_id', 'work_item_id'])` (no duplicate snapshots per sprint/item).
- **Indexes:** `index(['sprint_id', 'outcome'])`, FK indexes on `work_item_id` and `moved_to_sprint_id`.
- **Foreign key deletion rules:** `sprint_id` → `restrictOnDelete()`, `work_item_id` → `restrictOnDelete()`, `moved_to_sprint_id` → `nullOnDelete()` (if a target *Planned* sprint is later deleted before starting, the snapshot remains intact with `outcome = 'moved_to_sprint'`).
- **Eloquent model note:** Set `const UPDATED_AT = null;`. Treat completed sprint snapshots as read-only.
- **Eloquent relationships:** `sprint()` (`belongsTo` `Sprint`, `sprint_id`), `workItem()` (`belongsTo` `WorkItem`), `movedToSprint()` (`belongsTo` `Sprint`, `moved_to_sprint_id`).

---

### 3.7 `bug_details`

**Purpose:** One-to-one bug report details attached to `work_items` rows where `type = 'bug'` (`C-02` / `D-12`, `C-04`).

| Column | Type | Nullable | Default | Constraints / Notes |
|---|---|---|---|---|
| `id` | `bigint unsigned` | No | auto | PK |
| `work_item_id` | `bigint unsigned` | No | — | Unique FK → `work_items.id` (`RESTRICT`) |
| `severity` | `varchar(10)` | No | — | `BugSeverity` enum (`s1`, `s2`, `s3`, `s4`) |
| `environment` | `varchar(120)` | No | — | Required per `C-02` (`D-12`) |
| `steps_to_reproduce` | `text` | No | — | Required per `C-02` (`D-12`) |
| `expected_result` | `text` | No | — | Required per `C-02` (`D-12`) |
| `actual_result` | `text` | No | — | Required per `C-02` (`D-12`) |
| `related_item_id` | `bigint unsigned` | Yes | `null` | FK → `work_items.id` (`RESTRICT`); optional, same project, `!= work_item_id` |
| `plan_by_date` | `date` | Yes | `null` | Set for `S2` = 1 working day ahead in `Asia/Phnom_Penh` (`OD-05`) |
| `needs_triage` | `boolean` | No | `false` | `true` for `S3` / `S4` |
| `created_at` | `timestamp` | Yes | `null` | — |
| `updated_at` | `timestamp` | Yes | `null` | — |

- **Unique constraints:** `unique('work_item_id')` (enforces at most one `bug_details` per work item).
- **Indexes:** `index('severity')` (for open `S1` bug queries in Attention Feed), FK index on `related_item_id`.
- **Foreign key deletion rules:** `work_item_id` → `restrictOnDelete()`, `related_item_id` → `restrictOnDelete()`.
- **Eloquent relationships:** `workItem()` (`belongsTo` `WorkItem`, `work_item_id`), `relatedItem()` (`belongsTo` `WorkItem`, `related_item_id`).

---

### 3.8 `status_histories`

**Purpose:** Append-only record of every actual Kanban status transition (`OD-13`, `C-05`). Independent of blocking fields (`D-05`).

| Column | Type | Nullable | Default | Constraints / Notes |
|---|---|---|---|---|
| `id` | `bigint unsigned` | No | auto | PK |
| `work_item_id` | `bigint unsigned` | No | — | FK → `work_items.id` (`RESTRICT`) |
| `from_status` | `varchar(20)` | No | — | `WorkItemStatus` enum; NOT NULL (`C-05`) — no-op moves are not logged |
| `to_status` | `varchar(20)` | No | — | `WorkItemStatus` enum; validated `!= from_status` |
| `changed_by_user_id` | `bigint unsigned` | No | — | FK → `users.id` (`RESTRICT`) |
| `changed_at` | `timestamp` | No | `CURRENT_TIMESTAMP` | Transition timestamp (append-only, no `updated_at`) |

- **Unique constraints:** none (an item may move between the same two statuses multiple times).
- **Indexes:** `index(['work_item_id', 'changed_at'])`, FK index on `changed_by_user_id`.
- **Foreign key deletion rules:** `work_item_id` → `restrictOnDelete()`, `changed_by_user_id` → `restrictOnDelete()`.
- **Eloquent model note:** Set `public $timestamps = false;` and cast `changed_at` to `datetime`.
- **Eloquent relationships:** `workItem()` (`belongsTo` `WorkItem`), `changedBy()` (`belongsTo` `User`, `changed_by_user_id`).

---

### 3.9 `time_entries`

**Purpose:** Records time spent by a user on a work item (`FR-08`, `D-02`, `OD-09`). No billing, payroll, or automatic timers.

| Column | Type | Nullable | Default | Constraints / Notes |
|---|---|---|---|---|
| `id` | `bigint unsigned` | No | auto | PK |
| `work_item_id` | `bigint unsigned` | No | — | FK → `work_items.id` (`RESTRICT`) |
| `user_id` | `bigint unsigned` | No | — | FK → `users.id` (`RESTRICT`) |
| `minutes` | `int unsigned` | No | — | Positive integer (`> 0`) validated in FormRequest (optional DB `CHECK`) |
| `logged_date` | `date` | No | — | Date work was performed |
| `note` | `text` | Yes | `null` | Optional short description |
| `created_at` | `timestamp` | Yes | `null` | — |
| `updated_at` | `timestamp` | Yes | `null` | — |

- **Unique constraints:** none (a user may log multiple entries on the same item/date).
- **Indexes:** `index(['work_item_id', 'logged_date'])`, `index('user_id')`.
- **Foreign key deletion rules:** `work_item_id` → `restrictOnDelete()`, `user_id` → `restrictOnDelete()`.
- **Ownership & access:** Authorized project members can view project entries. Users may create, edit, and delete **only their own** entries (`TimeEntryPolicy`); modifying another user's entry returns HTTP `403`.
- **Eloquent relationships:** `workItem()` (`belongsTo` `WorkItem`), `user()` (`belongsTo` `User`).

---

## 4. PHP Backed Enum Definitions

Store under `app/Enums/` as string-backed PHP enums cast on models:

| Enum | Backing Values | Used On |
|---|---|---|
| `UserRole` | `admin`, `project_manager`, `product_owner`, `developer`, `qa` | `users.role` |
| `ProjectCriticality` | `low`, `medium`, `high` | `projects.criticality` |
| `ProjectProfile` | `lite`, `standard`, `formal` | `projects.suggested_profile`, `projects.profile` |
| `ProjectStatus` | `draft`, `active` | `projects.status` |
| `WorkItemType` | `epic`, `story`, `task`, `bug` | `work_items.type` |
| `WorkItemPriority` | `low`, `medium`, `high`, `critical` | `work_items.priority` (`D-01`) |
| `WorkItemStatus` | `todo`, `in_progress`, `review`, `done` | `work_items.status`, `sprint_items.status_at_completion`, `status_histories.from_status`, `status_histories.to_status` |
| `SprintStatus` | `planned`, `active`, `completed` | `sprints.status` |
| `SprintItemOutcome` | `completed`, `moved_to_sprint`, `returned_to_backlog` | `sprint_items.outcome` (`C-01`) |
| `BugSeverity` | `s1`, `s2`, `s3`, `s4` | `bug_details.severity` |

Display labels (e.g., `"In progress"`, `"Project Manager"`, `"S1"`) belong in a `label(): string` method on each enum.

---

## 5. Integrity Enforcement: Database vs. Application Layer

> Simple single-column foreign keys prevent dangling IDs, **not** cross-project mismatches. Same-project integrity is intentionally enforced in FormRequests and service classes rather than composite foreign keys, keeping Eloquent models and migrations beginner-friendly.

| Rule | DB-Enforced | Application-Enforced (Policy / FormRequest / Service) |
|---|---|---|
| Valid existing FK IDs | Yes (`FOREIGN KEY`) | Yes (`exists:` validation) |
| Unique project `key` | Yes (`UNIQUE`) | Yes (validation + immutable after first item per `C-05`) |
| No duplicate project membership | Yes (`UNIQUE(project_id, user_id)`) | Yes |
| Unique item key & number per project | Yes (`UNIQUE(project_id, item_key)` & `item_number`) | Yes (`lockForUpdate()` counter transaction) |
| No duplicate sprint snapshot | Yes (`UNIQUE(sprint_id, work_item_id)`) | Yes |
| At most one `bug_details` per work item | Yes (`UNIQUE(work_item_id)`) | Yes |
| Every `Bug` has exactly one `bug_details`; non-Bugs have none | No (cannot express cross-table condition without triggers) | Yes (Bug Report service creates both atomically; direct Bug creation disabled per `C-02`) |
| Core 5 bug report fields required | Yes (`NOT NULL` on `bug_details`) | Yes (FormRequest `required`) |
| Same-project `epic_id` (and parent must have `type = 'epic'`) | No | Yes (FormRequest + service check; `Epic` cannot nest under another `Epic`) |
| Same-project `sprint_id` (and `Epic` cannot enter a sprint) | No | Yes (FormRequest + service check) |
| Same-project `moved_to_sprint_id` (must be `planned`/`active` target sprint) | No | Yes (sprint completion service) |
| Same-project `related_item_id` (and `!= work_item_id`) | No | Yes (Bug Report FormRequest + service) |
| `assignee_id` and `blocked_by_user_id` belong to project | No | Yes (membership validation in FormRequest/service) |
| One `active` sprint per project | No (MySQL 8.4 lacks partial unique indexes) | Yes (`lockForUpdate()` on `projects` row in transaction) |
| Inclusive sprint date overlap (`start_date <= end && end_date >= start`) | No | Yes (`lockForUpdate()` on `projects` row in transaction) |
| `end_date >= start_date` | Optional `CHECK` | Yes (FormRequest) |
| `time_entries.minutes > 0` | Optional `CHECK` | Yes (FormRequest `integer|min:1`) |
| `from_status != to_status` | Optional `CHECK` | Yes (board transition service skips no-op moves) |
| Block requires `blocked_reason` and `blocked_by_user_id` | No | Yes (FormRequest + service; cleared on unblock) |
| `Lite` project hides Sprints page | No | Yes (Policy + UI; `403`/`404` deferred `D-16`) |
| Profile locked when project is `active` | No | Yes (Policy + FormRequest/service) |
| Completed sprints and `sprint_items` read-only | No | Yes (Policy + service) |
| Own-only edit/delete on `time_entries` | No | Yes (`TimeEntryPolicy`) |
| No work item deletion in initial app (`D-17`) | Partially (`RESTRICT` FKs block referenced deletes) | Yes (no delete route/action; Policy denies delete) |

---

## 6. Foreign Key Deletion Summary

| Parent Table | Child Column | `ON DELETE` | Reason |
|---|---|---|---|
| `users` | `projects.created_by` | `RESTRICT` | Preserve creator audit reference |
| `users` | `project_members.user_id` | `CASCADE` | Remove access grants if a user is ever deleted |
| `users` | `work_items.created_by` | `RESTRICT` | Preserve work item reporter/creator |
| `users` | `work_items.assignee_id` | `SET NULL` | Unassign item if an assignee is ever deleted |
| `users` | `work_items.blocked_by_user_id` | `RESTRICT` | Prevent blocked item from losing required block owner |
| `users` | `status_histories.changed_by_user_id` | `RESTRICT` | Preserve history actor |
| `users` | `time_entries.user_id` | `RESTRICT` | Preserve logged time author |
| `projects` | `project_members.project_id` | `CASCADE` | Clean up memberships if project is deleted |
| `projects` | `sprints.project_id` | `RESTRICT` | Protect sprint history (project deletion is out of scope) |
| `projects` | `work_items.project_id` | `RESTRICT` | Protect work items and keys (project deletion is out of scope) |
| `sprints` | `work_items.sprint_id` | `SET NULL` | Fallback for Planned sprint deletion (service repositions items first) |
| `sprints` | `sprint_items.sprint_id` | `RESTRICT` | Protect completed sprint snapshots |
| `sprints` | `sprint_items.moved_to_sprint_id` | `SET NULL` | Allows deleting a later *Planned* target sprint without losing snapshot |
| `work_items` | `work_items.epic_id` | `RESTRICT` | `C-03` (`D-17`): preserve parent/child integrity |
| `work_items` | `sprint_items.work_item_id` | `RESTRICT` | `C-03` (`D-17`): preserve sprint snapshots |
| `work_items` | `bug_details.work_item_id` | `RESTRICT` | `C-03` (`D-17`): preserve bug report |
| `work_items` | `bug_details.related_item_id` | `RESTRICT` | `C-03` (`D-17`): preserve related-bug links |
| `work_items` | `status_histories.work_item_id` | `RESTRICT` | `C-03` (`D-17`): preserve status history |
| `work_items` | `time_entries.work_item_id` | `RESTRICT` | `C-03` (`D-17`): preserve time entries |

> `C-03` (`D-17`): work item deletion is not supported in the initial app. Planned sprint deletion (`FR-05`) and own time-entry deletion (`D-02`) remain supported.

---

## 7. Transaction- and Concurrency-Sensitive Rules

All rules below run inside `DB::transaction()` and lock the parent `projects` row with `Project::whereKey($projectId)->lockForUpdate()->firstOrFail()` where concurrency matters:

1. **Sequential work item key generation (`D-04`):**
   - Lock the `projects` row.
   - Read `$number = $project->next_item_number` and build `"{$project->key}-{$number}"`.
   - Increment and save `next_item_number` (never compute from `COUNT(*)` or `MAX(item_number)`).
   - Insert `work_items` (and `bug_details` in the same transaction when `type = 'bug'`).
   - Keys are never reset or reused. Unique constraints `(project_id, item_number)` and `(project_id, item_key)` act as the final database safety net.
2. **Project creation (`FR-02`):**
   - Compute `suggested_profile`, save `projects` as `draft`, and insert creator into `project_members` atomically.
3. **Bug report creation (`C-02`, `FR-06`):**
   - Lock `projects` row, allocate next item key, insert `work_items` (`type = 'bug'`), insert `bug_details`, apply severity routing (`S1` → active sprint or top of backlog; `S2` → `plan_by_date` + flag; `S3`/`S4` → top of backlog + `needs_triage = true`), and dispatch Laravel database notifications.
4. **Sprint creation/date updates & sprint start (`FR-05`, `OD-11`):**
   - Lock `projects` row before checking inclusive overlap (`start_date <= $endDate AND end_date >= $startDate` excluding self).
   - On start: lock `projects` row, verify no other `active` sprint exists in the project, require non-null `capacity >= 0` (`D-03`), require `over_capacity_note` if committed `story_points > capacity`, set `status = 'active'` and `started_at = now()`.
5. **Sprint completion & snapshots (`C-01`, `FR-05`, `OD-02`):**
   - Lock `projects` and `sprints` rows.
   - Verify sprint is `active` and validate PM's per-item destination for every unfinished item (`status != 'done'`).
   - **First**, capture `sprint_items` snapshots for every item currently in the sprint (`item_key_snapshot`, `title_snapshot`, `story_points_snapshot`, `status_at_completion`, `outcome`, optional `moved_to_sprint_id`).
   - **Then**, move unfinished items to their chosen target sprint (or `sprint_id = null` at top of backlog if no eligible sprint / PM chose backlog). Leave `done` items with their `sprint_id`.
   - Set sprint `status = 'completed'` and `completed_at = now()`.
6. **Deleting a `Planned` sprint (`FR-05`):**
   - Verify `status === 'planned'` (reject `active` or `completed`).
   - Lock `projects` row, shift existing backlog items' `position` down by the count of returning items, move the sprint's items to `sprint_id = null` with top positions (exact relative order deferred: `D-14`), then delete the sprint row.
7. **Kanban status transition (`FR-04`, `OD-13`):**
   - Lock the `work_items` row (only `story`, `task`, `bug` allowed).
   - If `$newStatus === $item->status`, return early (no history row written).
   - Update `status` and `status_changed_at = now()`.
   - First transition to `in_progress`: set `started_at = now()` if `started_at` is `null` (never overwrite).
   - Transition to `done`: set `done_at = now()`.
   - Leaving `done`: set `done_at = null` and increment `reopened_count`.
   - Insert append-only `status_histories` row (`from_status`, `to_status`, `changed_by_user_id`, `changed_at`).

---

## 8. MySQL 8.4 vs. SQLite Test Compatibility

| Area | MySQL 8.4 (Development) | SQLite In-Memory (Tests) | Handling |
|---|---|---|---|
| Row-level locking (`lockForUpdate()`) | Enforced by InnoDB | No-op (SQLite serializes database writes globally) | Use `lockForUpdate()` inside transactions; manually verify concurrent key generation and sprint activation against MySQL 8.4 |
| Partial unique index (e.g., one active sprint) | Not supported | Supported | Not used; enforced via `lockForUpdate()` on `projects` row |
| Unsigned integers & FK enforcement | Native | Supported; Laravel enables `PRAGMA foreign_keys = ON` | Standard Laravel `foreignId()` / `unsignedInteger()` methods work on both |
| `CHECK` constraints | Enforced (8.0.16+) | Enforced (3.25+) | Keep primary validation in FormRequests; `CHECK` optional |
| Date comparisons (`DATE`) | Native `YYYY-MM-DD` | Stored as `TEXT` `YYYY-MM-DD` | Standard ISO dates sort identically via Eloquent `whereDate` / `date` casts |
| JSON notifications `data` | `TEXT` JSON string | `TEXT` JSON string | Use Laravel's default `notifications` migration |

Avoid MySQL-only SQL functions (e.g., `DATE_ADD`, `DATEDIFF`, `NOW()` expressions in migrations or raw queries). Perform working-day math in PHP (`Carbon` in `Asia/Phnom_Penh`).

---

## 9. Query Strategy, Eager Loading, and Extensions

### Eager-Loading Strategy (Preventing N+1 Queries)

- **Project listing:** `withCount('members')` (scoped via `project_members` for non-Admin users).
- **Backlog view:** `whereNull('sprint_id')->with(['epic', 'assignee', 'bugDetail'])->withSum('timeEntries', 'minutes')->orderBy('position')`.
- **Kanban board view:** `where('sprint_id', $activeSprint->id)->where('type', '!=', WorkItemType::Epic)->with(['assignee', 'blockedBy', 'bugDetail', 'epic'])->withSum('timeEntries', 'minutes')`.
- **Sprint detail (completed):** read from `$sprint->sprintItems()->orderBy('item_key_snapshot')->get()` so snapshots reflect completion state accurately.
- **No database queries inside Blade views.**

### Attention Feed Calculation (`FR-07`, `OD-12`)

No table, no cache, and no background jobs. Computed per project on read:

1. **Items blocked > 3 working days:** Query `work_items` where `project_id = ?` and `is_blocked = true` (using `index(['project_id', 'is_blocked', 'blocked_at'])`). Filter in PHP by Mon–Fri working days elapsed since `blocked_at` in `Asia/Phnom_Penh` (`OD-05`).
2. **Exceeded WIP limits:** Count non-`Epic` items per `status` in the active sprint (comparing against `projects.wip_limit_todo`, `wip_limit_in_progress`, `wip_limit_review`, `wip_limit_done` when non-null). Violations raise warnings only and never block card movement (`OD-04`).
3. **Open `S1` bugs:** Query `work_items` joined via `whereHas('bugDetail', fn ($q) => $q->where('severity', BugSeverity::S1))` where `project_id = ?`, `type = WorkItemType::Bug`, and `status != WorkItemStatus::Done`.

Exact urgency ordering between the three warning types remains deferred (`D-13`).

### Time Logging Totals (`FR-08`, `D-02`, `OD-09`)

- Logged time is summed from `time_entries.minutes` via `withSum('timeEntries', 'minutes')` (or `$workItem->timeEntries()->sum('minutes')`).
- Compared against `work_items.estimated_minutes` (kept completely separate from `story_points`).
- Rendered in hours and minutes in the UI (display locations deferred: `D-11`).

---

## 10. Requirements Traceability

| Requirement | Decisions | Tables / Columns Supporting It |
|---|---|---|
| `FR-01` Auth & roles | `OD-03`, `OD-14`, `C-05` | `users` (`role`, `email`, `password`), `project_members` |
| `FR-02` Projects & profiles | `OD-06`, `OD-07`, `C-05` | `projects` (`key`, `team_size`, `duration_weeks`, `external_customer`, `contract`, `criticality`, `suggested_profile`, `profile`, `status`), `project_members` |
| `FR-03` Backlog | `OD-08`, `D-01`, `D-03`, `D-04`, `C-03` | `projects.next_item_number`, `work_items` (`item_number`, `item_key`, `type`, `epic_id`, `priority`, `story_points`, `position`, `estimated_minutes`) |
| `FR-04` Kanban board | `OD-04`, `OD-05`, `OD-13`, `D-05`, `C-05` | `projects.wip_limit_*`, `work_items` (`status`, `started_at`, `done_at`, `reopened_count`, `status_changed_at`, `is_blocked`, `blocked_reason`, `blocked_by_user_id`, `blocked_at`), `status_histories` |
| `FR-05` Sprints | `OD-02`, `OD-11`, `D-03`, `C-01` | `sprints`, `work_items.sprint_id`, `sprint_items` |
| `FR-06` Bug reporting | `OD-01`, `OD-10`, `D-06`, `D-12`/`C-02`, `C-04` | `work_items` (`type = 'bug'`), `bug_details`, `notifications` |
| `FR-07` Attention Feed | `OD-05`, `OD-12` | Calculated from `work_items`, `bug_details`, `projects.wip_limit_*` (no dedicated table) |
| `FR-08` Time Logging | `OD-09`, `D-02` | `work_items.estimated_minutes`, `time_entries` |

---

## 11. Checkpoint D & Remaining Deferred Decisions

### Approved in Checkpoint D

| ID | Summary |
|---|---|
| `C-01` | Option B approved: 9 business tables including `sprint_items` completion snapshot (`item_key_snapshot`, `title_snapshot`, `story_points_snapshot`, `status_at_completion`, `outcome`, nullable `moved_to_sprint_id`). |
| `C-02` (`D-12`) | All `Bug` work items must be created via the Bug Report workflow; core 5 bug fields are `NOT NULL` in `bug_details`. |
| `C-03` (`D-17`) | No work item deletion in initial app; `restrictOnDelete()` on referencing FKs; no `softDeletes()`. Planned sprint deletion and own time-entry deletion remain supported. |
| `C-04` | Separate 1:1 `bug_details` table linked via unique `work_item_id` FK. |
| `C-05` | Store `projects.suggested_profile`; global `users.role` (no role column on `project_members`); `status_histories.from_status` `NOT NULL` with append-only `changed_at`; lock `projects.key` after first item. |

### Remaining Deferred Implementation Details (Unchanged)

| ID | Module | Summary |
|---|---|---|
| `D-07` | `FR-06` | Missing `related_item_id` developer or missing PM/PO recipients when reporting an `S1` bug. |
| `D-08` | `FR-04` / `FR-07` | Working-day rounding rules and weekend start timestamp handling (`Asia/Phnom_Penh`, Mon–Fri). |
| `D-09` | `FR-04` | Confirming which roles may block/unblock board cards. |
| `D-10` | `FR-02` | Whether PO, Developer, and QA can view assigned `Draft` projects or only `Active` projects. |
| `D-11` | `FR-08` | Exact UI locations displaying logged vs. estimated time. |
| `D-13` | `FR-07` | Exact urgency sort order within the Attention Feed. |
| `D-14` | `FR-05` | Relative ordering of multiple items returned to backlog top when deleting a `Planned` sprint. |
| `D-15` | `FR-05` | Whether blank sprint goal or unassigned items on the start checklist are warnings or block starting. |
| `D-16` | `FR-02` | HTTP response (`403` vs. `404`) for direct URL access to Sprints on a `Lite` project. |
