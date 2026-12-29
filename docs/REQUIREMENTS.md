# SprintFlow Requirements

- **Ticket:** `SF-003`
- **Project:** SprintFlow
- **Checkpoint:** D — Database Design Approved (**`SF-004` design and ERD documented** in [DATABASE-DESIGN.md](DATABASE-DESIGN.md) and [ERD.md](ERD.md); `D-12` and `D-17` resolved)
- **Implementation status:** Documentation only — no application features, migrations, or ERD exist yet.
- **Team:** Group 09 — 5 students, 4-week deadline (see [Project proposal](PROJECT-PROPOSAL.md#team) for members; Checkpoint A decision A3 resolved)
- **Related documents:** [Project proposal](PROJECT-PROPOSAL.md), [Contributor and AI guidelines](../AGENTS.md), [AI session log](AI-LOG.md)

## Status labels used in this document

- **Required (Assignment)** — explicitly mandated by the university assignment.
- **Approved (Checkpoint B)** — owner-approved requirements decision (`OD-01`–`OD-14`).
- **Approved (Checkpoint C):** owner-approved database-related decision (`D-01`–`D-06`).
- **Approved (Checkpoint D):** owner-approved database design decision (`C-01`–`C-05`, resolving `D-12` and `D-17`).
- **Denied (Required / Approved):** explicitly excluded by the assignment or approved checkpoints.
- **Deferred — resolve before relevant implementation:** minor detail (`D-07`–`D-11`, `D-13`–`D-16`) left open for its development ticket; **not** approved yet.

---

## 1. Approved Technical & Scope Decisions

| Area | Approved Choice | Basis |
|---|---|---|
| Project name | SprintFlow | Approved |
| Framework | Laravel 13 on PHP 8.4 (keep `composer.json` as-is; it permits `^8.3`+) | Approved |
| Database | MySQL 8.4 LTS (run via Docker Compose) | Approved |
| Frontend | Blade, Tailwind CSS and Alpine.js (install Alpine.js in the first frontend ticket that needs it) | Approved |
| Automated testing | In-memory SQLite (`phpunit.xml`), with manual MySQL verification for database-specific behavior | Approved |
| Architecture | Standard Laravel monolith | Approved |
| Team size | 5 students, 4-week deadline | Required (Assignment) |
| Selected extensions | Attention Feed (`FR-07`) and Time Logging (`FR-08`) | Approved |
| Timezone | `Asia/Phnom_Penh` | Approved (`OD-05`) |

---

## 2. Functional Requirements

### FR-01 — Authentication, Users and Authorization

- **Required (Assignment):**
  - Users can **log in** and **log out** securely.
  - Five fixed roles: **Admin**, **Project Manager (PM)**, **Product Owner (PO)**, **Developer**, and **QA**.
  - **Developers** and **QA** can only access projects they belong to.
  - Only **PM** and **Admin** can create projects and sprints.
  - Authorization is enforced server-side through **Laravel Policies** (hiding a button is not authorization).
- **Approved (Checkpoint B):**
  - Fixed backed PHP role enum and Laravel Policies — **no** dynamic permission system or third-party authorization package (`OD-03`).
  - All non-admin permissions are restricted to authorized (assigned) projects (`OD-03`).
  - **Admin** creates and manages user accounts (`OD-14`).
  - **No** public self-registration, **no** email verification workflow, and **no** password reset workflow (`OD-14`).
  - Seed **one demo account per required role** (`OD-14`).
- **Approved (Checkpoint H / `SF-007` Final Acceptance):**
  - Retain **Option A — Admin-created accounts** as the official SprintFlow MVP account management model: only authorized Admins create user accounts and assign or modify roles; users authenticate with their assigned credentials; last-Admin protection is mandatory; public self-registration and invitation-based registration remain outside MVP scope.

### FR-02 — Project Management

- **Required (Assignment):**
  - Project fields: `key`, `name`, `objective`, `team_size`, `duration` (weeks), `external_customer`, `contract`, and `criticality`.
  - Profile suggestion rules (strict precedence order):
    1. **Formal** — if `external_customer` is true, OR `contract` is true, OR `criticality` is high.
    2. **Lite** — otherwise, if `team_size <= 3` AND `duration <= 6 weeks`.
    3. **Standard** — otherwise.

```mermaid
flowchart TD
    Start["Evaluate project attributes"] --> FormalCheck{"External customer OR contract OR high criticality?"}
    FormalCheck -->|Yes| Formal["Suggest: Formal"]
    FormalCheck -->|No| LiteCheck{"Team size <= 3 AND duration <= 6 weeks?"}
    LiteCheck -->|Yes| Lite["Suggest: Lite"]
    LiteCheck -->|No| Standard["Suggest: Standard"]
```

  - The **PM** can accept or override the suggested profile.
  - New projects start as **`Draft`**.
  - The **PM** can activate projects (`Draft` → `Active`).
  - **`Lite`** projects hide the **Sprints** page.
- **Approved (Checkpoint B):**
  - PM (and Admin per `OD-03`) can accept or override the suggested profile **while the project is `Draft`**; the profile is **locked after activation** (`OD-06`).
  - Support **only `Draft` and `Active`** project states — **no** archived, suspended, or completed states (`OD-07`).
  - `Draft` projects are managed by **PM** and **Admin** (`OD-07`).

### FR-03 — Backlog Management

- **Required (Assignment):**
  - Work item types: **Epic**, **Story**, **Task**, and **Bug**.
  - Optional relationship to a parent **Epic**.
  - Unique project-specific item keys.
  - Work item fields: `title`, `description`, `acceptance_criteria`, `story_points`, `priority`, `assignee`, and `status`.
  - **Drag-and-drop reordering** with persistent ordering.
- **Approved (Checkpoint B — `OD-08`):**
  - Sequential project-specific keys (e.g., `SF-1`, `SF-2`, `SF-3`).
  - Four priority levels.
  - One optional parent `Epic`.
  - Simple integer ordering field for persistent backlog order.
- **Approved (Checkpoint C):**
  - **Priority levels (`D-01`):** `Low`, `Medium` (default), `High`, and `Critical`, represented by a PHP backed enum.
  - **Story points & estimation (`D-03`):** `story_points` is a non-negative integer defaulting to `0`; `estimated_minutes` may be `null` until estimated (kept separate from `story_points`).
  - **Keys & Epics (`D-04`):**
    - One shared sequential item counter per project across `Epic`, `Story`, `Task`, and `Bug`.
    - Keys remain unique and are **never reused after deletion**.
    - An item's optional parent `Epic` must belong to the **same project**.
    - **`Epic`** items remain in the **backlog** as grouping items only.
    - **`Story`**, **`Task`**, and **`Bug`** items may appear on the **board** and in **sprints**.
    - `PROMPT-003` must design safe sequential key generation without unnecessary infrastructure.
- **Approved (Checkpoint D):**
  - **`D-12` / `C-02`:** Every `Bug` work item must be created through the Bug Report workflow (including when started from the backlog); direct `Bug` creation bypassing validation, routing, or notifications is not allowed.
  - **`D-17` / `C-03`:** Work item deletion is **not** supported in the initial application (no `softDeletes()`, archival workflow, or recycle bin). Planned sprint deletion (`FR-05`) and own time-entry deletion (`D-02`) remain supported.

### FR-04 — Kanban Board

- **Required (Assignment):**
  - Columns (statuses): **To do**, **In progress**, **Review**, and **Done**.
  - Configurable **WIP limits** with visual highlighting when exceeded.
  - **Drag-and-drop** status changes persisted to the database.
  - Persistent **status history**.
  - First transition to **In progress** sets `started_at` (later transitions back to **In progress** do not overwrite it).
  - Transition to **Done** sets `done_at`.
  - Moving **out of Done** clears `done_at` and increments `reopened_count`.
  - **Working-day age** in current status (Monday–Friday).
  - **Blocked items** with `reason`, `owner`, and blocked duration.
- **Approved (Checkpoint B):**
  - WIP limits are configurable **per board column**, **disabled by default**, produce a visible warning when exceeded, and **do not prevent card movement** (`OD-04`).
  - Working days are **Monday through Friday** in **`Asia/Phnom_Penh`**, excluding Saturdays and Sundays, with **no public holiday calendar** (`OD-05`). Apply consistently across board age, blocked duration, bug planning deadlines, and Attention Feed.
  - Card movement is allowed between **all four** board columns (`OD-13`).
  - Record **every actual status transition** in the history table — **no** configurable workflows (`OD-13`).
- **Approved (Checkpoint C — `D-05`):**
  - Store current blocking fields **directly on the work item**: `is_blocked`, `blocked_reason`, `blocked_by_user_id` (responsible block owner), and `blocked_at`.
  - A blocked item requires a reason and responsible owner.
  - Calculate current blocked duration using the approved working-day rules (`OD-05`).
  - Clear the blocking fields when the item is unblocked.
  - **No** separate block-history table; keep the mandatory board status history independent of blocking fields.

### FR-05 — Sprint Management

- **Required (Assignment):**
  - Sprint states: **Planned**, **Active**, and **Completed**.
  - Only **one Active sprint** per project at a time.
  - Sprint dates **cannot overlap** within the same project.
  - Sprint fields: `name`, `goal`, `start_date`, and `end_date`.
  - Add backlog items to sprints (`Story`, `Task`, `Bug` per `D-04`).
  - **Start checklist** covering capacity, total story points, unassigned items, and sprint goal.
  - PM enters sprint **capacity**; exceeding capacity requires a **note**.
  - On completion, **unfinished items** move to the next sprint or backlog per the PM's choice.
  - **Completed sprints are read-only**.
  - **Deleting a Planned sprint** returns its items to the **top of the backlog**.
- **Approved (Checkpoint B):**
  - An **unfinished item** is any item whose status is **not `Done`** (`OD-02`).
  - During sprint completion, the PM chooses the next sprint or backlog **for each unfinished item**; if no eligible next sprint exists, return the item to the **backlog** (`OD-02`).
  - Use **inclusive sprint date boundaries** when checking overlap (`OD-11`).
  - Keep sprint validation straightforward — **no** additional workflow states (`OD-11`).
- **Approved (Checkpoint C — `D-03`):**
  - Sprint `capacity` may be `null` while the sprint is **`Planned`**.
  - `capacity` is **required** when starting a sprint and must be a **non-negative integer** (`>= 0`).
  - When total committed story points exceed `capacity`, an explanation note is required.
- **Approved (Checkpoint D — `C-01`):**
  - Completed sprint history is preserved via a read-only `sprint_items` completion snapshot (item key, title, story points, status at completion, and outcome) captured inside the completion transaction before unfinished items are moved.

### FR-06 — Bug Reporting

- **Required (Assignment):**
  - Fields: `title`, `severity` (`S1`, `S2`, `S3`, `S4`), `environment`, `steps_to_reproduce`, `expected_result`, `actual_result`, and `related_item_id`.
  - **S1:** add to the active sprint and notify **PM**, **PO**, and the **related item's developer**.
  - **S2:** flag for **PM** and **PO** to plan within **one working day**.
  - **S3 and S4:** move to the **top of the backlog** and label **`Needs triage`**.
  - Display **notification recipients before submission**.
  - Use **Laravel Notifications**.
- **Approved (Checkpoint B):**
  - If an **S1** bug is reported when **no active sprint exists**, place it at the **top of the project backlog** (do **not** auto-create a sprint) and notify the PM, PO, and related item's developer immediately where applicable (`OD-01`).
  - Use **Laravel database notifications** only — **no** email, SMS, or external messaging integrations (`OD-10`).
- **Approved (Checkpoint C — `D-06`):**
  - Associate bug-specific fields with the corresponding `Bug` work item: `severity`, `environment`, `steps_to_reproduce`, `expected_result`, `actual_result`, `related_item_id` (optional), `plan_by_date`, and `needs_triage`.
  - Store the `S2` planning deadline in `plan_by_date` (calculated via `OD-05` working-day rules).
  - Preserve the `S3`/`S4` `needs_triage` flag.
  - Physical table layout (columns on `work_items` vs. separate bug details table) will be decided in `PROMPT-003`.
- **Approved (Checkpoint D — `C-02` / `D-12`, `C-04`):**
  - Bug-specific fields live in a separate one-to-one `bug_details` table linked to `work_items` via unique `work_item_id`.
  - Every `Bug` must be created through the Bug Report workflow atomically with its `bug_details` record; `severity`, `environment`, `steps_to_reproduce`, `expected_result`, and `actual_result` are required (`NOT NULL`).

### FR-07 — Attention Feed

- **Required (Assignment):**
  - Items **blocked for more than three working days** (using `OD-05` calculation).
  - **WIP limit violations**.
  - **Open S1 bugs**.
- **Approved (Checkpoint B — `OD-12`):**
  - Provide a **per-project** Attention Feed.
  - Present the **most urgent warnings first** (exact sort order: `D-13`).
  - **No** separate notification engine or background processing system.

### FR-08 — Time Logging

- **Required (Assignment):**
  - Record time spent on work items.
  - Display **logged time against estimated time**.
- **Approved (Checkpoint B — `OD-09`):**
  - Store estimated and logged time as **integer minutes**.
  - Keep estimated time **separate from `story_points`**.
  - Display time in **hours and minutes**.
  - Allow authorized users to **log their own time**.
  - **No** billing, payroll, or automatic time tracking.
- **Approved (Checkpoint C — `D-02`):**
  - Use a simple `time_entries` entity with: `id`, `work_item_id`, `user_id`, `minutes`, `logged_date`, `note` (optional), `created_at`, and `updated_at`.
  - `minutes` must be a **positive integer** (`> 0`).
  - Users can **create, edit, and delete their own** time entries; they **cannot** modify another user's entries.
  - **Authorized project members** can view project time entries.

---

## 3. Approved Role-Permission Matrix (`OD-03`)

All non-admin permissions are **restricted to authorized (assigned) projects**. Authorization uses a fixed backed PHP enum and Laravel Policies — no dynamic permissions or third-party authorization packages.

| Action | Admin | PM | PO | Developer | QA | Basis |
|---|---|---|---|---|---|---|
| Manage users | Yes | No | No | No | No | Approved (`OD-03`, `OD-14`) |
| View all projects | Yes | No | No | No | No | Approved (`OD-03`) |
| View assigned projects | Yes | Yes | Yes | Yes | Yes | Required for Dev/QA (`FR-01`); Approved for all (`OD-03`) |
| Create projects | Yes | Yes | No | No | No | Required (`FR-01`) |
| Manage project settings (incl. profile override & activation) | Yes | Yes | No | No | No | Required for PM (`FR-02`); Approved for Admin (`OD-03`, `OD-06`, `OD-07`) |
| Manage project members | Yes | Yes | No | No | No | Approved (`OD-03`) |
| Manage backlog | Yes | Yes | Yes | No | No | Approved (`OD-03`) |
| Reorder backlog | Yes | Yes | Yes | No | No | Approved (`OD-03`) |
| Move board cards | Yes | Yes | Yes | Yes | Yes | Approved (`OD-03`) |
| Configure WIP limits | Yes | Yes | No | No | No | Approved (`OD-03`) |
| Manage sprints (create, capacity, start, complete, delete Planned) | Yes | Yes | No | No | No | Required for create/PM actions (`FR-01`, `FR-05`); Approved for Admin (`OD-03`) |
| Report bugs | Yes | Yes | Yes | Yes | Yes | Approved (`OD-03`) |
| View Attention Feed | Yes | Yes | Yes | Yes | Yes | Approved (`OD-03`) |
| Log own time (create, edit, delete own; view project entries) | Yes | Yes | Yes | Yes | Yes | Approved (`OD-03`, `OD-09`, `D-02`) |

> Note: Per `D-02`, no user may edit or delete another user's time entries.

---

## 4. Technical Requirements & Team Rules

Aligned with [AGENTS.md](../AGENTS.md):

1. **Laravel migrations:** All schema changes via migrations with foreign keys and indexes. Never edit tables by hand or modify migrations already merged into `main`.
2. **Eloquent relationships:** Declare typed return values and prefer relationships over manual joins.
3. **PHP Enums:** Use backed PHP enums cast on models for fixed sets (roles, project profiles, project statuses, item types, priorities per `D-01`, board statuses, sprint states, bug severities).
4. **Form Requests:** Validate all submitted input in Form Request classes.
5. **Policies:** Enforce server-side authorization on every protected action.
6. **Thin controllers:** Authorize, validate, call the model or service class, return a response.
7. **Dedicated business rule classes:** Put non-trivial logic (profile suggestion, working-day calculations, sprint overlap/start/completion rules, bug routing, status transitions, safe key generation) in small classes under `app/Services`.
8. **Eager loading:** Use `with()` or `load()` on the Kanban board, backlog, and list views to prevent N+1 queries. No database queries in Blade views.
9. **Factories and seeders:** Provide model factories and seeders for local setup and testing.
10. **Demo users:** Seed one demo account for each of the five roles using placeholder, non-production credentials (`OD-14`).
11. **Automated tests:** At least **25 passing automated tests** via `php artisan test` (in-memory SQLite), covering the required business rules, validation failures, and forbidden access. Verify any MySQL-specific behavior manually against MySQL 8.4.
12. **Laravel Pint:** Pass `vendor/bin/pint --test`.
13. **Secret protection:** Never commit `.env`, passwords, API keys, or tokens. Use `config()` outside `config/` files. Keep CSRF enabled, escape output with `{{ }}`, and define `$fillable` explicitly.
14. **Team collaboration & pull requests:** One branch per ticket (`feature/SF-000-short-description`), ticket-prefixed commits (`SF-000 type: summary`), GitHub Projects tracking, and **teammate review before merging into `main`**.
15. **Antigravity CLI & AI session logging:** Use Google Antigravity CLI (one ticket per session, plan approval before edits) and maintain **at least 3 actual AI session log entries per team member per week** in [docs/AI-LOG.md](AI-LOG.md). Never fabricate entries.
16. **Schedule & submission:** Five-student team on a **four-week schedule**, finishing with working code, migrations/seeders, ≥ 25 passing tests, passing Pint check, reviewed PR history, up-to-date docs, actual AI session logs, and sprint retrospectives in [docs/retrospectives/README.md](retrospectives/README.md).

---

## 5. Acceptance Criteria & Edge Cases

### AC-01 — Authentication, Users and Authorization (`FR-01`)
- Guests visiting protected pages are redirected to login.
- Valid users can log in and log out; no public self-registration, email verification, or password reset routes exist.
- Only **Admin** can manage user accounts (other roles receive HTTP `403`).
- Only **Admin** can view all projects; **PM**, **PO**, **Developer**, and **QA** attempting to access an unassigned project receive HTTP `403`.
- **PO**, **Developer**, and **QA** attempting to create projects, manage project settings/members, configure WIP limits, or manage sprints receive HTTP `403`.
- **Developer** and **QA** attempting to manage or reorder the backlog receive HTTP `403`.
- All 5 demo role accounts are created by the seeder.

### AC-02 — Project Management (`FR-02`)
- **Profile suggestion precedence:**
  - `team_size = 2`, `duration = 4 weeks`, `external_customer = true` → **`Formal`**.
  - `team_size = 2`, `duration = 4 weeks`, `contract = true` → **`Formal`**.
  - `team_size = 2`, `duration = 4 weeks`, `criticality = high` → **`Formal`**.
  - `team_size = 3`, `duration = 6 weeks`, none of the Formal flags → **`Lite`**.
  - `team_size = 4`, `duration = 6 weeks`, none of the Formal flags → **`Standard`**.
  - `team_size = 3`, `duration = 7 weeks`, none of the Formal flags → **`Standard`**.
- New projects start in **`Draft`** status; only **`Draft`** and **`Active`** states exist.
- While **`Draft`**, PM/Admin can accept or override the suggested profile and activate the project.
- After activation (**`Active`**), attempts to change the profile are rejected.
- On **`Lite`** projects, the **Sprints** page link is hidden (`D-16` covers direct URL response).

### AC-03 — Backlog Management (`FR-03`)
- Admin, PM, and PO can create and edit `Epic`, `Story`, `Task`, and `Bug` items with all required fields (`Bug` items must use the Bug Report workflow per `C-02` / `D-12`).
- Work item deletion is disabled in the initial application (`C-03` / `D-17`).
- Priority defaults to **`Medium`** and accepts only `Low`, `Medium`, `High`, or `Critical` (`D-01`).
- `story_points` defaults to `0` and rejects negative values; `estimated_minutes` accepts `null` or non-negative integer (`D-03`).
- **Keys (`D-04`):** items receive project-scoped sequential keys (`SF-1`, `SF-2`, `SF-3`) shared across all types; duplicate keys are rejected; deleting an item does **not** reuse its key.
- **Epics (`D-04`):** an item may link to one optional parent `Epic` from the **same project** (cross-project Epic links are rejected). `Epic` items stay in the backlog only and do not appear on the Kanban board or in sprints.
- Drag-and-drop reordering updates the integer ordering field and persists across reloads.

### AC-04 — Kanban Board (`FR-04`)
- Renders **To do**, **In progress**, **Review**, and **Done** columns for `Story`, `Task`, and `Bug` items (`Epic` excluded per `D-04`).
- Cards can move freely between all four columns by any authorized project member.
- Every actual status change writes a status history record (no-op moves to the same column do not).
- **WIP limits:** disabled by default; when configured and exceeded, the column shows a visible warning and appears in the Attention Feed, **without blocking** the card move.
- First transition to **In progress** sets `started_at`; returning to **In progress** later preserves the original `started_at`.
- Transition to **Done** sets `done_at`.
- **Reopening:** moving out of **Done** clears `done_at`, increments `reopened_count`, and records history.
- **Working-day age:** counts Mon–Fri only in `Asia/Phnom_Penh` (Sat/Sun excluded; no holiday calendar). E.g., Friday → Monday counts as 1 working day (`D-08` covers rounding/weekend starts).
- **Blocked items (`D-05`):** blocking requires `blocked_reason` and `blocked_by_user_id`, sets `is_blocked = true` and `blocked_at`, and displays current blocked duration using `OD-05` working-day rules. Unblocking clears all four blocking fields without affecting board status history.

### AC-05 — Sprint Management (`FR-05`)
- Sprints use only **Planned**, **Active**, and **Completed** states.
- **Multiple active sprints:** starting a second sprint in a project that already has an `Active` sprint fails. Separate projects may each have one `Active` sprint.
- **Sprint date overlap (inclusive):** Sprint 1 ending `2026-01-10` and Sprint 2 starting `2026-01-10` overlap and fail validation.
- Only `Story`, `Task`, and `Bug` items can be added to sprints (`Epic` rejected per `D-04`).
- **`capacity` (`D-03`):** may be `null` while `Planned`; must be a non-negative integer (`>= 0`) and is **required** when starting a sprint.
- Starting a sprint displays the checklist (capacity, total story points, unassigned items, sprint goal).
- Exceeding capacity fails starting unless an explanation note is provided (`D-15` covers blank goal / unassigned item warnings).
- **Completion:** PM chooses next sprint or backlog **for each unfinished item** (status != `Done`); if no eligible next sprint exists, unfinished items return to the backlog.
- **Completed sprints are read-only**; edits or membership changes are rejected.
- Deleting a **Planned** sprint removes it and returns its items to the **top of the backlog** (`D-14`).

### AC-06 — Bug Reporting (`FR-06`)
- Saves `title`, `severity`, `environment`, `steps_to_reproduce`, `expected_result`, `actual_result`, and optional `related_item_id` (`D-06`).
- Displays intended notification recipients **before submission**.
- Sends **Laravel database notifications** (no email/SMS/external integrations).
- **Bug routing:**
  - **S1 with active sprint:** adds to active sprint + notifies PM, PO, and related item's developer immediately (`D-07`).
  - **S1 without active sprint:** places at **top of the project backlog** (does not auto-create a sprint) + notifies PM, PO, and related item's developer immediately (`D-07`).
  - **S2:** flags for PM and PO with stored `plan_by_date` (1 working day in `Asia/Phnom_Penh`, Mon–Fri).
  - **S3 / S4:** places at **top of the backlog** with `needs_triage = true` (`Needs triage` label).

### AC-07 — Attention Feed (`FR-07`)
- Scoped **per project**; visible to all authorized project members.
- Shows: (1) items blocked `> 3` working days (`Asia/Phnom_Penh` Mon–Fri), (2) exceeded WIP limits, (3) open `S1` bugs.
- Orders most urgent warnings first (`D-13`).
- Resolved conditions (unblocked, WIP back within limit, `S1` bug closed) disappear automatically.

### AC-08 — Time Logging (`FR-08`)
- Authorized project members can create, edit, and delete their **own** `time_entries` (`minutes` positive integer, `logged_date`, optional `note`).
- Missing or non-positive `minutes` fail validation.
- Attempting to edit or delete another user's time entry returns HTTP `403` (`D-02`).
- Authorized project members can view time entries in the project.
- Displays total logged time and `estimated_minutes` in **hours and minutes**, comparing logged against estimated (separate from `story_points`).
- No billing, payroll, or automatic timer features exist.

---

## 6. Scope Boundaries (Out of Scope)

- Microservices
- Mobile applications
- Real-time chat
- Payment systems, billing, or payroll
- Third-party integrations (including email, SMS, or external messaging)
- AI-powered application features
- Dynamic permission systems or third-party authorization packages
- Public self-registration, email verification, or password reset workflows
- Public holiday calendars, configurable board workflows, separate block-history tables, or separate background notification engines
- Automatic time tracking
- Archived, suspended, or completed project states
- Advanced reporting beyond the selected extensions (`Attention Feed` and `Time Logging`)

---

## 7. Assignment Requirements Coverage Audit

> **Note:** Coverage below verifies that **requirements** are documented. No application features have been implemented yet.

| Assignment Area | Reference | Basis | Status |
|---|---|---|---|
| A — Users and roles | `FR-01`, Section 3, `AC-01`, `OD-03`, `OD-14` | Assignment + Checkpoint B | Documented |
| B — Projects and profile suggestion | `FR-02`, `AC-02`, `OD-06`, `OD-07` | Assignment + Checkpoint B | Documented |
| C — Backlog | `FR-03`, `AC-03`, `OD-08`, `D-01`, `D-03`, `D-04` | Assignment + Checkpoints B & C | Documented |
| D — Kanban board | `FR-04`, `AC-04`, `OD-04`, `OD-05`, `OD-13`, `D-05` | Assignment + Checkpoints B & C | Documented |
| E — Sprints | `FR-05`, `AC-05`, `OD-02`, `OD-11`, `D-03`, `D-04` | Assignment + Checkpoints B & C | Documented |
| F — Bug reports | `FR-06`, `AC-06`, `OD-01`, `OD-10`, `D-06` | Assignment + Checkpoints B & C | Documented |
| G — Attention Feed & Time Logging | `FR-07`, `FR-08`, `AC-07`, `AC-08`, `OD-09`, `OD-12`, `D-02` | Assignment + Checkpoints B & C | Documented |
| Laravel technical requirements | Section 4 (#1–#13) | Assignment + `AGENTS.md` | Documented |
| ≥ 25 automated tests covering mandatory rules | Section 4 (#11) | Assignment | Documented (2 default tests currently exist) |
| Antigravity CLI usage | Section 4 (#15) | Assignment | Documented |
| ≥ 3 actual AI log entries/person/week | Section 4 (#15) & [AI-LOG.md](AI-LOG.md) | Assignment | Documented |
| Team collaboration & teammate PR reviews | Section 4 (#14) | Assignment | Documented |
| Four-week development schedule | Section 1 & Section 4 (#16) | Assignment | Documented |
| Final submission requirements | Section 4 (#16) | Assignment | Documented |

---

## 8. Checkpoint B Decisions Log (`OD-01`–`OD-14`)

All 14 original open decisions are **Approved (Checkpoint B)** and retained for traceability.

| ID | Module | Approved Resolution (Checkpoint B) | Status |
|---|---|---|---|
| `OD-01` | `FR-06` | `S1` → active sprint if one exists, else top of project backlog; notify PM, PO, and related item's developer immediately where applicable; do not auto-create a sprint. | Approved (Checkpoint B) |
| `OD-02` | `FR-05` | Unfinished = status != `Done`; PM picks next sprint or backlog per item; return to backlog if no eligible next sprint; completed sprints read-only. | Approved (Checkpoint B) |
| `OD-03` | `FR-01` / Matrix | Fixed role enum + Laravel Policies; exact 14-row matrix in Section 3; non-admin restricted to authorized projects; no dynamic permissions or third-party authz package. | Approved (Checkpoint B) |
| `OD-04` | `FR-04` | WIP limits configurable per column, disabled by default, visible warning on exceed, never block card movement. | Approved (Checkpoint B) |
| `OD-05` | `FR-04`–`FR-07` | Mon–Fri working days in `Asia/Phnom_Penh`; exclude Sat/Sun; no public holiday calendar; consistent across all modules. | Approved (Checkpoint B) |
| `OD-06` | `FR-02` | Preserve precedence; PM accepts/overrides while `Draft`; lock profile after activation; `Lite` hides Sprints page. | Approved (Checkpoint B) |
| `OD-07` | `FR-02` | Only `Draft` and `Active` states; new projects start `Draft`; `Draft` managed by PM & Admin; no archived/suspended/completed states. | Approved (Checkpoint B) |
| `OD-08` | `FR-03` | Project-specific sequential keys (`SF-1`, `SF-2`); 4 priority levels; 1 optional parent `Epic`; simple integer ordering field. | Approved (Checkpoint B) |
| `OD-09` | `FR-08` | Integer minutes for estimated & logged time (separate from `story_points`); display hours & minutes; log own time; compare logged vs. estimated; no billing/payroll/auto-tracking. | Approved (Checkpoint B) |
| `OD-10` | `FR-06` | Laravel database notifications only; no email/SMS/external messaging; keep S1–S4 routing, recipient preview, S2 1-working-day flag, and S3/S4 `Needs triage` label. | Approved (Checkpoint B) |
| `OD-11` | `FR-05` | Inclusive sprint date boundaries; no overlap within project; 1 active sprint per project; start checklist + capacity note rule; deleted planned sprint items return to top of backlog; no extra states. | Approved (Checkpoint B) |
| `OD-12` | `FR-07` | Per-project Attention Feed; blocked > 3 working days, exceeded WIP limits, open S1 bugs; most urgent first; no separate notification engine or background processing. | Approved (Checkpoint B) |
| `OD-13` | `FR-04` | Free movement between all 4 columns; record every actual transition in history; keep `started_at`, `done_at`, `reopened_count`, and blocked fields; no configurable workflows. | Approved (Checkpoint B) |
| `OD-14` | `FR-01` | Admin creates/manages users; login & logout only; no self-registration, email verification, or password reset; 1 seeded demo account per role. | Approved (Checkpoint B) |

---

## 9. Checkpoint C Decisions & Deferred Details (`D-01`–`D-17`)

### A. Approved Checkpoint C Decisions (`D-01`–`D-06`)

| ID | Module | Approved Resolution (Checkpoint C) | Status |
|---|---|---|---|
| `D-01` | `FR-03` | Priority levels: `Low`, `Medium` (default), `High`, `Critical` (PHP backed enum). | Approved (Checkpoint C) |
| `D-02` | `FR-08` | `time_entries` entity (`id`, `work_item_id`, `user_id`, `minutes` > 0, `logged_date`, optional `note`, timestamps); own create/edit/delete; authorized project members can view; cannot edit others' entries. | Approved (Checkpoint C) |
| `D-03` | `FR-05` / `FR-03` | Sprint `capacity` nullable while `Planned`, required non-negative integer when starting; `story_points` non-negative integer defaulting to `0`; note required when points > capacity; `estimated_minutes` nullable. | Approved (Checkpoint C) |
| `D-04` | `FR-03` | Single shared sequential counter per project across all types (`SF-1`, `SF-2`, `SF-3`); unique, never reused after deletion; optional same-project parent `Epic`; `Epic` backlog-only; `Story`/`Task`/`Bug` on board and sprints. | Approved (Checkpoint C) |
| `D-05` | `FR-04` | Direct fields on work item (`is_blocked`, `blocked_reason`, `blocked_by_user_id`, `blocked_at`); require reason & owner when blocked; clear on unblock; no separate block-history table; board status history kept independent. | Approved (Checkpoint C) |
| `D-06` | `FR-06` | Bug fields (`severity`, `environment`, `steps_to_reproduce`, `expected_result`, `actual_result`, optional `related_item_id`, `plan_by_date`, `needs_triage`) linked to the `Bug` work item; physical table layout decided in `PROMPT-003`. | Approved (Checkpoint C) |

### B. Deferred Decisions (`D-07`–`D-17`)

None of the items below are approved yet. Resolve each before implementing the affected ticket.

| ID | Module | Description | DB Design Dependency? | Status |
|---|---|---|---|---|
| `D-07` | `FR-06` | Handling missing `related_item_id` developer or missing PM/PO recipients when reporting an `S1` bug. | No | Deferred — resolve before relevant implementation |
| `D-08` | `FR-04` / `FR-07` | Working-day rounding rules and weekend start timestamp handling (`Asia/Phnom_Penh`, Mon–Fri). | No | Deferred — resolve before relevant implementation |
| `D-09` | `FR-04` | Confirming which roles may block/unblock board cards (e.g., same roles that can move cards). | No | Deferred — resolve before relevant implementation |
| `D-10` | `FR-02` | Whether PO, Developer, and QA can view `Draft` projects they belong to, or only `Active` projects. | No | Deferred — resolve before relevant implementation |
| `D-11` | `FR-08` | Exact UI locations where logged vs. estimated time is displayed (detail page, board card, sprint view). | No | Deferred — resolve before relevant implementation |
| `D-12` | `FR-06` | All `Bug` work items must be created through the Bug Report workflow (including from the backlog). The 5 core bug report fields (`severity`, `environment`, `steps_to_reproduce`, `expected_result`, `actual_result`) are `NOT NULL` in `bug_details`. | Resolved (`C-02`) | Approved (Checkpoint D) |
| `D-13` | `FR-07` | Exact urgency sort order within the Attention Feed (open `S1` bugs vs. blocked > 3 days vs. WIP violations). | No | Deferred — resolve before relevant implementation |
| `D-14` | `FR-05` | Relative ordering of multiple items returned to the top of the backlog when deleting a `Planned` sprint. | No | Deferred — resolve before relevant implementation |
| `D-15` | `FR-05` | Whether blank sprint goal or unassigned items on the start checklist are warnings or block starting. | No | Deferred — resolve before relevant implementation |
| `D-16` | `FR-02` | Exact HTTP response (`403` vs. `404`) for direct URL access to the Sprints page on a `Lite` project. | No | Deferred — resolve before relevant implementation |
| `D-17` | `FR-03` | Work item deletion is not supported in the initial application; referencing FKs use `RESTRICT` and no `softDeletes()` are added. Planned sprint deletion and own time-entry deletion remain supported. | Resolved (`C-03`) | Approved (Checkpoint D) |

---

## 10. Database Design & ERD Status (`PROMPT-003` / `SF-004`)

`SF-004` database design and ERD documentation are recorded in [DATABASE-DESIGN.md](DATABASE-DESIGN.md) and [ERD.md](ERD.md), incorporating Checkpoint D decisions (`C-01`–`C-05`), including the resolution of `D-12` (`C-02`) and `D-17` (`C-03`). Remaining deferred details (`D-07`–`D-11`, `D-13`–`D-16`) must be resolved before implementing their respective tickets.
