# SprintFlow Project Proposal

## Overview

SprintFlow is a lightweight web application that helps small teams plan and track project work. It is a university group assignment built by five students in four weeks.

## Objectives

- Bring a team's backlog, sprints, bugs and logged time together in one place.
- Make it easy to see what needs attention.
- Satisfy the assignment requirements with a small codebase that every team member can explain.

## Required modules

> **Status update (Checkpoint B):** The **Pending** bullets below reflect the original pre-approval proposal. Those decisions have now been resolved by Checkpoint B. See [docs/REQUIREMENTS.md](REQUIREMENTS.md) as the authoritative requirements baseline.

Items under **Confirmed** are assignment requirements. Items under **Pending** are implementation decisions the team still has to make, in the module's ticket, before building it.

### 1. Authentication and user roles

Users sign in and out securely. Their role determines what they can see and do.

- **Confirmed:** the roles are Admin, Project Manager, Product Owner, Developer and QA.
- **Pending:** the exact permissions of each role.

### 2. Project management and profile suggestions

Authorized users create and manage projects and their members. The application suggests a suitable project profile.

- **Confirmed:** the project profiles are Lite, Standard and Formal. Lite projects hide the Sprints page.
- **Pending:** the information and rules used to suggest a profile, and any other differences between profiles.

### 3. Backlog management

Project members create, edit and prioritize the work items waiting to be done.

- **Pending:** item types, fields and priority levels.

### 4. Kanban board

Work items appear in columns by status, and users move them as work progresses.

- **Confirmed:** the columns are To do, In progress, Review and Done. Work in progress (WIP) limits apply, and exceeding one raises an Attention Feed warning.
- **Pending:** the WIP limit values and where they are set, and any restrictions on moving items between columns.

### 5. Sprint management

Teams create time-limited sprints, select backlog items for them, and start and complete them.

- **Confirmed:** the Sprints page is hidden for Lite projects.
- **Pending:** what happens to unfinished items when a sprint ends.

### 6. Bug reporting and notifications

Users report bugs and follow their progress. Relevant users are notified of important changes.

- **Confirmed:** bugs have a severity that includes S1, and open S1 bugs raise an Attention Feed warning.
- **Pending:** the other severity levels, which events send notifications, and how they are delivered.

### 7. Attention Feed

A single view warns users about work that needs attention.

- **Confirmed:** it warns about:
  - items blocked for more than three working days
  - WIP limits that have been exceeded
  - open S1 bugs
- **Pending:** how warnings are ordered, who sees them, and whether public holidays count as working days.

### 8. Time Logging

Users record time spent on work items.

- **Confirmed:** the application compares logged time against estimated time.
- **Pending:** who can view or edit entries, and where the comparison is shown.

## Team

**Group:** Group 09 (5 students) — *Checkpoint A decision A3 resolved.*

1. Choeun Nary
2. Oum Rachanpisal
3. Toch Nita
4. Try Limhai
5. Khorn Sopheaktra

*Individual roles and development ticket assignments are not assigned yet.*

## Technology

| Area | Choice |
|---|---|
| Backend | Laravel 13, PHP 8.4 |
| Database | MySQL 8.4 LTS through Docker Compose |
| Frontend | Blade, Tailwind CSS, Alpine.js |
| Quality | Laravel automated tests, Laravel Pint |
| Collaboration | GitHub, GitHub Projects |
| AI assistance | Google Antigravity CLI |

## Out of scope

- Microservices or a separate frontend application
- Native mobile applications
- Features beyond the eight modules, unless the assignment requires them

## Ways of working

- Work is split into small tickets, each with its own branch and reviewed pull request.
- Contributors follow [AGENTS.md](../AGENTS.md).
- AI use is recorded in the [AI log](AI-LOG.md).
- Each sprint ends with a [retrospective](retrospectives/README.md).
