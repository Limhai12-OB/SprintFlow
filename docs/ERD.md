# SprintFlow Entity Relationship Diagram

- **Ticket:** `SF-004` (`PROMPT-003`)
- **Branch:** `feature/SF-004-database-design`
- **Source of truth:** [DATABASE-DESIGN.md](DATABASE-DESIGN.md)

The diagram below shows all **9 business tables** and their **19 foreign key relationships**. Laravel's standard `notifications` table (polymorphic) and retained infrastructure tables (`password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`) are omitted to keep the business schema readable.

## Business Entity Relationship Diagram

```mermaid
erDiagram
    users {
        bigint id PK
        varchar name
        varchar email UK
        timestamp email_verified_at "nullable, unused"
        varchar password
        varchar role "enum"
        varchar remember_token "nullable"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    projects {
        bigint id PK
        varchar key UK "locked after 1st item"
        varchar name
        text objective
        smallint team_size
        smallint duration_weeks
        boolean external_customer
        boolean contract
        varchar criticality "enum"
        varchar suggested_profile "enum"
        varchar profile "enum"
        varchar status "enum: draft, active"
        smallint wip_limit_todo "nullable"
        smallint wip_limit_in_progress "nullable"
        smallint wip_limit_review "nullable"
        smallint wip_limit_done "nullable"
        int next_item_number
        bigint created_by FK
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    project_members {
        bigint id PK
        bigint project_id FK, UK "unique with user_id"
        bigint user_id FK, UK "unique with project_id"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    sprints {
        bigint id PK
        bigint project_id FK
        varchar name
        text goal "nullable"
        date start_date
        date end_date
        varchar status "enum"
        int capacity "nullable while planned"
        text over_capacity_note "nullable"
        timestamp started_at "nullable"
        timestamp completed_at "nullable"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    work_items {
        bigint id PK
        bigint project_id FK, UK "unique with item_number, item_key"
        bigint epic_id FK "nullable, self-ref"
        bigint sprint_id FK "nullable, current sprint"
        bigint assignee_id FK "nullable"
        bigint created_by FK
        int item_number UK "unique with project_id"
        varchar item_key UK "unique with project_id"
        varchar type "enum"
        varchar title
        text description "nullable"
        text acceptance_criteria "nullable"
        int story_points
        varchar priority "enum"
        varchar status "enum"
        int position
        int estimated_minutes "nullable"
        timestamp started_at "nullable"
        timestamp done_at "nullable"
        int reopened_count
        timestamp status_changed_at
        boolean is_blocked
        text blocked_reason "nullable"
        bigint blocked_by_user_id FK "nullable"
        timestamp blocked_at "nullable"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    sprint_items {
        bigint id PK
        bigint sprint_id FK, UK "unique with work_item_id"
        bigint work_item_id FK, UK "unique with sprint_id"
        varchar item_key_snapshot
        varchar title_snapshot
        int story_points_snapshot
        varchar status_at_completion "enum"
        varchar outcome "enum"
        bigint moved_to_sprint_id FK "nullable"
        timestamp created_at
    }

    bug_details {
        bigint id PK
        bigint work_item_id FK, UK "1:1 for bugs"
        varchar severity "enum"
        varchar environment
        text steps_to_reproduce
        text expected_result
        text actual_result
        bigint related_item_id FK "nullable"
        date plan_by_date "nullable"
        boolean needs_triage
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    status_histories {
        bigint id PK
        bigint work_item_id FK
        varchar from_status "enum"
        varchar to_status "enum"
        bigint changed_by_user_id FK
        timestamp changed_at
    }

    time_entries {
        bigint id PK
        bigint work_item_id FK
        bigint user_id FK
        int minutes
        date logged_date
        text note "nullable"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    users ||--o{ projects : "creates"
    users ||--o{ project_members : "assigned via"
    projects ||--o{ project_members : "has member"
    projects ||--o{ sprints : "contains"
    projects ||--o{ work_items : "contains"
    sprints o|--o{ work_items : "current assignment"
    sprints ||--o{ sprint_items : "completion snapshot"
    sprints o|--o{ sprint_items : "moved to target"
    work_items ||--o{ sprint_items : "snapshotted in"
    work_items o|--o{ work_items : "parent epic"
    users o|--o{ work_items : "assigned to"
    users ||--o{ work_items : "created"
    users o|--o{ work_items : "blocked by"
    work_items ||--o| bug_details : "has bug details"
    work_items o|--o{ bug_details : "related item"
    work_items ||--o{ status_histories : "tracks status"
    users ||--o{ status_histories : "changed by"
    work_items ||--o{ time_entries : "logs time"
    users ||--o{ time_entries : "records time"
```

## Key Relationship Explanations

| # | Relationship | Cardinality | Notes |
|---|---|---|---|
| 1 | `users` → `projects` (`created_by`) | 1 to 0..* | Every project records its creator. |
| 2–3 | `users` ↔ `projects` via `project_members` | * to * | Unique `(project_id, user_id)` prevents duplicate assignments. Access and PM/PO identification use `users.role` (no role column on the pivot). |
| 4 | `projects` → `sprints` | 1 to 0..* | Each sprint belongs to one project. |
| 5 | `projects` → `work_items` | 1 to 0..* | `item_number` and `item_key` are unique within each project. |
| 6 | `sprints` → `work_items` (`sprint_id`) | 0..1 to 0..* | Current sprint assignment (`NULL` = backlog). Only `Story`, `Task`, and `Bug` items may enter sprints. |
| 7–9 | `sprints` / `work_items` → `sprint_items` | 1 to 0..* (plus optional `moved_to_sprint_id`) | Append-only completion snapshot with unique `(sprint_id, work_item_id)`. |
| 10 | `work_items` → `work_items` (`epic_id`) | 0..1 to 0..* | Optional parent `Epic` in the same project (`Epic` cannot nest under another `Epic`). |
| 11–13 | `users` → `work_items` (`assignee_id`, `created_by`, `blocked_by_user_id`) | 0..1 / 1 to 0..* | Assignee and block owner are optional (`blocked_by_user_id` required while `is_blocked = true`); creator is required. |
| 14 | `work_items` → `bug_details` (`work_item_id`) | 1 to 0..1 | Unique FK. Application enforces exactly one row for `Bug` items and zero rows for `Epic`/`Story`/`Task`. |
| 15 | `work_items` → `bug_details` (`related_item_id`) | 0..1 to 0..* | Optional same-project item related to the bug (`!= work_item_id`). |
| 16–17 | `work_items` / `users` → `status_histories` | 1 to 0..* | Append-only transition records (`from_status` ≠ `to_status`) with actor and `changed_at`. |
| 18–19 | `work_items` / `users` → `time_entries` | 1 to 0..* | User-owned logged minutes; users may only edit/delete their own entries. |

## Current Sprint Assignment vs. Completed Sprint Snapshots

- **Current assignment (`work_items.sprint_id`):** Answers *"Where is this item right now?"* Backlog items have `sprint_id = NULL`. Active Kanban boards and `S1` bug routing read this single column directly.
- **Completed sprint snapshot (`sprint_items`):** Answers *"What was in Sprint 1 when it finished, and what happened to each item?"* When Sprint 1 completes, the application writes a read-only snapshot row for every item inside the completion transaction (preserving `item_key_snapshot`, `title_snapshot`, `story_points_snapshot`, `status_at_completion`, `outcome`, and optional `moved_to_sprint_id`) **before** reassigning unfinished items to Sprint 2 or the backlog. Later edits or reassignments to a work item never change completed sprint history.

## Same-Project Enforcement Note

Single-column foreign keys guarantee referenced IDs exist, **not** that two records share the same `project_id`. FormRequests and service classes enforce same-project rules for `epic_id`, `sprint_id`, `moved_to_sprint_id`, `related_item_id`, `assignee_id`, and `blocked_by_user_id` (see [DATABASE-DESIGN.md Section 5](DATABASE-DESIGN.md#5-integrity-enforcement-database-vs-application-layer)).
