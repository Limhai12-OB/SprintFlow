# SprintFlow

SprintFlow is a lightweight project management web application, built as a university group assignment by Group 09 (five students — see [team members](docs/PROJECT-PROPOSAL.md#team)). It is a single Laravel application using Blade, Tailwind CSS and MySQL.

See the [project proposal](docs/PROJECT-PROPOSAL.md) for the planned modules and [AGENTS.md](AGENTS.md) for the working rules.

## Development status

**Authentication & Admin user management baseline (`SF-006`, `SF-007`).** Session-based login/logout, five fixed global user roles (`UserRole` enum), the shared Blade/Tailwind application layout, a minimal role-aware dashboard, five demo role accounts, and Admin-only user management (`UserPolicy`, Admin-created accounts with search, pagination, and last-Admin protection) are in place. No project, backlog, Kanban, sprint, bug reporting, Attention Feed, or Time Logging features exist yet.

## Prerequisites

- PHP 8.4 with the `pdo_mysql` and `pdo_sqlite` extensions (SQLite is used by the tests)
- Composer 2
- Node.js 24 and npm (the version this setup was checked with)
- Docker with Docker Compose, for example Docker Desktop
- Git

## Local setup

Run these commands from the project directory.

1. Install the PHP dependencies:

   ```sh
   composer install
   ```

2. Create your local environment file:

   ```sh
   cp .env.example .env
   ```

   Open `.env` and replace the `DB_PASSWORD` placeholder with a password of your own. Letters and numbers are safest, because some symbols need quoting. Never commit `.env`.

3. Generate the application key:

   ```sh
   php artisan key:generate
   ```

4. Start MySQL and wait until it is healthy:

   ```sh
   docker compose up -d --wait
   ```

5. Create the database tables and seed the demo accounts:

   ```sh
   php artisan migrate
   php artisan db:seed
   ```

   `php artisan db:seed` runs `DemoUserSeeder`, which is repeatable and creates exactly five local development accounts (one per role). On a brand-new or disposable local database only, `php artisan migrate:fresh --seed` is also supported (do **not** run it against a database with data you want to keep).

6. Install and build the frontend assets:

   ```sh
   npm ci
   npm run build
   ```

   `npm ci` installs the exact versions in `package-lock.json`. Use `npm install` only when intentionally changing dependencies, and commit the updated lock file.

7. Start the application, then open <http://localhost:8000>:

   ```sh
   php artisan serve
   ```

While editing styles or scripts, run `npm run dev` in a second terminal.

`composer setup` combines several of these steps, but it also runs migrations. Use it only after `.env` is configured and MySQL is running.

## Authentication and demo accounts

SprintFlow uses session-based login and logout only (no public self-registration, email verification, or password reset). Unauthenticated visitors are redirected to `/login`; authenticated users are redirected to `/dashboard`. Application timezone is set to `Asia/Phnom_Penh`.

After running `php artisan db:seed`, the following **development-only** placeholder accounts are available:

| Role | Enum value | Name | Email | Password (local dev only) |
|---|---|---|---|---|
| Admin | `admin` | Demo Admin | `admin@sprintflow.test` | `password` |
| Project Manager | `project_manager` | Demo Project Manager | `pm@sprintflow.test` | `password` |
| Product Owner | `product_owner` | Demo Product Owner | `po@sprintflow.test` | `password` |
| Developer | `developer` | Demo Developer | `developer@sprintflow.test` | `password` |
| QA | `qa` | Demo QA | `qa@sprintflow.test` | `password` |

> **Warning:** These credentials are for local development and university demos only. Never use them in production.

## MySQL

Docker runs only the database. Laravel runs directly on your machine and connects to `127.0.0.1`.

| Task | Command |
|---|---|
| Start and wait until healthy | `docker compose up -d --wait` |
| Check status | `docker compose ps` |
| View logs | `docker compose logs mysql` |
| Stop, keeping data | `docker compose down` |
| Check Laravel's connection | `php artisan db:show` |

> **Warning:** `docker compose down -v` permanently deletes your local database.

**Port 3306 is already in use:** set `DB_PORT` in `.env` to a free port such as `3307`, then start MySQL again.

**Access denied after changing the database name, username or password:** MySQL applies these values only when its data volume is first created. Restore the original values. If you have no data to keep, you can instead delete the volume with the command in the warning above and start again.

## Tests

```sh
php artisan test
```

Tests use an in-memory SQLite database, so they do not need Docker and do not touch your development data.

## Formatting

```sh
vendor/bin/pint --test   # check only
vendor/bin/pint          # fix
```

## Documentation

- [Project proposal](docs/PROJECT-PROPOSAL.md)
- [AI session log](docs/AI-LOG.md)
- [Retrospectives](docs/retrospectives/README.md)
- [Contributor and AI agent guidelines](AGENTS.md)
