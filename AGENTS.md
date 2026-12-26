# SprintFlow: Guidelines for AI Agents and Contributors

Read this file before starting any ticket. It applies to people and AI agents alike.

## Purpose and scope

SprintFlow is a small project management web application. It is a university group assignment for five students with a four-week deadline.

- Build only what the current ticket and [the project proposal](docs/PROJECT-PROPOSAL.md) require.
- Prefer the simplest solution that a beginner can read and explain.
- Keep one Laravel application. Do not introduce microservices, a separate frontend application or extra architectural layers.

## Approved technology stack

- Laravel 13 on PHP 8.4
- MySQL 8.4 LTS, run with Docker Compose (the Laravel application is not containerized)
- Blade, Tailwind CSS and Alpine.js (Alpine.js is approved but not installed yet; add it in the first ticket that needs it)
- PHPUnit through `php artisan test`
- Laravel Pint
- GitHub and GitHub Projects
- Google Antigravity CLI

Ask for team approval before adding any other dependency.

## Coding conventions

- Follow standard Laravel naming and directory structure. Generate files with `php artisan make:*` where possible.
- Use typed parameters, return types and descriptive names.
- **Controllers** stay thin: authorize, validate, call the model or business rule class, return a response.
- **Business rules** that go beyond simple create, read, update and delete live in small dedicated classes, such as `app/Services`. Do not create a class for logic that a single Eloquent call covers.
- **Form Requests** handle validation of submitted data.
- **Policies** handle authorization. Hiding a button is not authorization.
- **Enums** (backed PHP enums, cast on the model) represent fixed values such as roles, statuses and priorities.
- **Eloquent relationships** are declared with return types and used instead of manual joins where practical.

## Database

- Change the schema only through migrations. Never edit tables by hand.
- Do not edit a migration that has been merged into `main`; add a new one.
- Add foreign keys and appropriate indexes.
- Eager load relationships that a list or view uses, with `with()` or `load()`, to avoid N+1 queries. Do not query the database from Blade views.
- Never run destructive commands (`migrate:fresh`, `migrate:refresh`, `migrate:reset`, `db:wipe`, `docker compose down -v`) without explicit human approval.

## Testing and formatting

Run both before opening a pull request:

```sh
php artisan test
vendor/bin/pint --test
```

Run `vendor/bin/pint` to fix formatting.

- Add feature tests for new behaviour, including validation failures and forbidden access.
- Tests use in-memory SQLite, configured in `phpunit.xml`, so they never touch the development database. Avoid MySQL-only SQL; if it is unavoidable, check it manually against MySQL and say so in the pull request.
- Do not delete or weaken a test just to make it pass.

## Git and pull requests

1. Start from an up-to-date `main`.
2. Create one branch per ticket: `feature/SF-000-short-description`.
3. Start commit messages with the ticket number: `SF-000 type: summary`, for example `SF-001 chore: initialize Laravel 13 project`.
4. Open a pull request into `main` that links the ticket and describes the changes and how they were tested.
5. Have a teammate review it before merging. Do not push directly to `main`.

AI agents must not commit, push or merge unless a human explicitly asks.

## Security and secrets

- Never commit `.env`, passwords, API keys or tokens. `.env.example` contains placeholders only.
- Never paste secrets into prompts, the AI log, issues or pull requests.
- Read environment variables through `config()`; call `env()` only inside `config/` files.
- Validate all input, authorize every protected action and keep CSRF protection enabled.
- Escape output with `{{ }}`. Avoid `{!! !!}` with user content.
- Define `$fillable` (or the equivalent model attribute) deliberately, and never mass assign unvalidated input.

## AI sessions

- Work on **one ticket per AI session**. Start a new session for the next ticket.
- Agents present a plan and wait for human approval before making changes.
- Agents ask before running commands that modify the environment.
- Record every session in [docs/AI-LOG.md](docs/AI-LOG.md): the goal, the prompt, agent changes, human corrections, rejected changes and verification results.
- Record only what actually happened. Never invent sessions, results, corrections or team member names.
- A human reviews and understands all generated code before it is merged.
