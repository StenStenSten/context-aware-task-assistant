# Context-Aware Task Assistant

A Laravel web application for managing personal tasks, habits, a shopping list, and shared group work. Users can sign in with email or Google, view a combined calendar of local tasks and Google Calendar events, and use a local LLM chat assistant that can create or update those records.

This repository is a thesis / portfolio project. The sections below describe the functionality that is actually implemented in the current codebase.

## Features

### Account and authentication
- Email and password registration, login, and logout
- Password reset via emailed reset links
- Google OAuth login with state validation
- Google accounts are linked only when the Google email is verified and the local account does not already have a password
- Account page for updating name, email, and password
- First-login onboarding questionnaire (work hours, productive time, notification preference) stored on a user profile
- In-app database notifications, including onboarding reminders and group invitations

### Tasks
- Create, list, view, edit, and delete personal tasks
- The personal task list shows tasks created by the signed-in user
- Fields: title, description, status, priority, due date, optional group, optional map location
- Status values: `pending`, `in_progress`, `completed`, `cancelled`
- Priority values: `low`, `medium`, `high`, `urgent`
- Optional location picker using Leaflet and OpenStreetMap
- Dashboard map previews for tasks that have coordinates

### Habits
- Create, list, view, edit, and delete habits
- Log completions, including an optional completion timestamp
- Current and longest streak calculation based on completion days
- Frequency values such as daily, weekly, twice a week, monthly, or a custom interval
- Habit records can store latitude, longitude, and a check-in radius; radius enforcement is implemented on the JSON API complete endpoint

### Shopping list
- Add items with a quantity
- Mark items purchased or not purchased
- Delete items
- Each item belongs to the signed-in user

### Groups
- Create groups and view groups the user belongs to
- Roles: owner, admin, member
- Invite members by email
- Existing users receive an in-app notification that stores the invitation id
- Unknown emails are sent a mail notification whose accept link contains the plaintext token
- Existing users accept from the in-app notification after signing in with the invited email address
- Mail recipients accept via the token link after signing in with the invited email address
- Invitation tokens are stored hashed, expire after 7 days, and cannot be reused
- Owner actions: promote a member to admin, transfer ownership, delete the group
- Members can leave a group; the owner must transfer ownership first
- Group tasks are shared: any group member may view, update, and delete them
- Any group member may create a group task from the task form, including the group page “Add task” link
- `POST /groups/{group}/tasks` on the web and API is limited to the group owner and admins

### Calendar
- Combined list of the user's dated tasks and Google Calendar events
- Dashboard “Upcoming” section using the same aggregation
- Google Calendar events are loaded when the user has a linked Google account
- Access and refresh tokens are stored on the `google_accounts` table with Laravel encrypted casts

### Chat assistant
- Authenticated chat page with stored message history
- The assistant runs against a local [Ollama](https://ollama.com/) model (default `qwen2.5:14b`)
- Each request includes the user's pending tasks, group tasks, shopping list, habits, group names, and Google Calendar events when available
- The model is asked to return JSON with a reply and an intent; the application then applies matching actions such as creating a task or adding a shopping item
- The chat page can send the browser's current coordinates; those values are saved as the user's last known location and used when the assistant creates a habit

### Dashboard
- Open personal tasks ordered by priority and due date
- Group task summaries
- Habit list
- Unpurchased shopping items
- Upcoming calendar items

### JSON API
Sanctum-protected JSON endpoints under `/api` cover authentication, account updates, dashboard counts, tasks, habits, groups, shopping items, calendar events, chat, and notifications. Habit completion on the API can require the caller to be within the habit's saved radius.

A separate mobile or SPA client is not included in this repository.

## Technology stack

| Layer | Technology |
| --- | --- |
| Language | PHP 8.2+ |
| Framework | Laravel 12 |
| Auth | Session authentication, Laravel Socialite (Google), Laravel Sanctum (API tokens) |
| Database | PostgreSQL. Current queries use PostgreSQL features such as `ILIKE` and JSON operators |
| Cache / queues | Configurable; Docker Compose includes Redis. Default `.env.example` uses database cache and database queues |
| Frontend | Blade templates, Tailwind CSS, Vite |
| Client UI | React 19 is used for the onboarding form |
| Maps | Leaflet, OpenStreetMap tiles, leaflet-control-geocoder |
| Calendar | Google Calendar API (`google/apiclient`) |
| Assistant | Ollama via `cloudstudio/ollama-laravel` |
| Containers | Docker Compose: PHP-FPM, Nginx, PostgreSQL, Redis, Node/Vite |
| Tests | PHPUnit feature and unit tests against PostgreSQL |

## Architecture

The application is a conventional Laravel monolith with server-rendered pages and a parallel JSON API.

```
Browser (Blade + small React onboarding form)
        │
        ▼
Web routes (session auth)          API routes (Sanctum tokens)
        │                                   │
        ▼                                   ▼
Controllers  ──► Policies / ownership checks
        │
        ├── Eloquent models (User, Task, Habit, Group, ShoppingItem, Chat, …)
        │
        └── Services
              ├── ChatAssistantService   → Ollama + local records
              ├── CalendarAggregatorService
              ├── GoogleCalendarService
              ├── GoogleTokenService     → token refresh
              └── GoogleAuthService      → verified Google account linking
```

**Request flow**
- Public pages: welcome, login, register, password reset, help center
- Authenticated web pages: dashboard, tasks, habits, shopping list, groups, calendar, chat, account, onboarding
- Authorization uses Laravel policies for tasks, habits, and groups, plus explicit owner checks on shopping items and notifications
- Personal tasks are limited to their owner. Group tasks are shared with every member of that group
- Users who have not completed onboarding are redirected to the onboarding form, except for logout and invitation acceptance

**Data model (main tables)**
- `users`, `user_profiles`, `google_accounts`
- `tasks`, `habits`, `habit_completions`
- `shopping_items`
- `groups`, `group_user`, `group_invitations`
- `chats`, `notifications`
- `personal_access_tokens`

**External services**
- Google OAuth and Calendar, when client credentials are configured
- Ollama, when a local model server is reachable
- SMTP or the log mailer, for password reset and invitation emails

Onboarding answers are stored, but the current assistant and dashboard do not read the profile fields when ranking or suggesting work.

## Requirements

- PHP 8.2 or newer, with PDO, `pdo_pgsql`, OpenSSL, Mbstring, Tokenizer, XML, Ctype, JSON, and BCMath
- Composer
- Node.js 20.19+ or 22.12+ and npm
- PostgreSQL
- Optional: Ollama, for the chat assistant
- Optional: a Google Cloud OAuth client, for Google login and Calendar
- Optional: Docker and Docker Compose

## Installation (local)

1. Clone the repository and enter the project directory.

2. Install PHP and JavaScript dependencies:

```bash
composer install
npm install
```

3. Create the environment file and application key:

```bash
cp .env.example .env
php artisan key:generate
```

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

4. Set the PostgreSQL password and any optional service credentials in `.env`. `.env.example` already uses PostgreSQL defaults:

```env
APP_NAME="Context-Aware Task Assistant"
APP_URL=http://localhost:8000

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=task_assistant
DB_USERNAME=postgres
DB_PASSWORD=your-database-password
```

5. Run migrations:

```bash
php artisan migrate
```

The default seeder can create a sample user (`test@example.com`) if you run `php artisan db:seed`. The factory password is `password`. Seeded users are marked as having completed onboarding.

6. Build frontend assets and start the app. Production assets in `public/build` are gitignored and must be generated locally:

```bash
npm run build
php artisan serve
```

For local development with Vite hot reload:

```bash
composer run dev
```

The site is then available at [http://localhost:8000](http://localhost:8000).

## Optional configuration

### Google login and Calendar

Create an OAuth client in Google Cloud Console and set:

```env
GOOGLE_WEB_CLIENT_ID=your-web-client-id
GOOGLE_CLIENT_SECRET=your-client-secret
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
GOOGLE_ANDROID_CLIENT_ID=your-android-client-id
```

`GOOGLE_CLIENT_ID` is accepted as a fallback for the web client ID. Authorized redirect URI must match `GOOGLE_REDIRECT_URI`. Calendar access also requires the Calendar API to be enabled for the Google project.

If a local password account already exists for the Google email address, Google login is rejected and the user must sign in with the password.

### Chat assistant (Ollama)

Install Ollama, pull the configured model, and set:

```env
OLLAMA_MODEL=qwen2.5:14b
OLLAMA_URL=http://127.0.0.1:11434
```

When the app runs in Docker and Ollama runs on the host, use `OLLAMA_URL=http://host.docker.internal:11434`. Chat requests fail if Ollama is not running.

### Mail

Password reset and group invitation emails use Laravel's mailer. `.env.example` sets `MAIL_MAILER=log`, which writes messages to the application log instead of sending them.

## Docker Compose

The repository includes `docker-compose.yml` for Nginx, PHP-FPM, PostgreSQL, Redis, and a Vite container.

```bash
docker compose up --build
```

Then, from the host or the `app` container, install dependencies, create `.env`, generate a key, and migrate. Point the database at the Compose service:

```env
DB_CONNECTION=pgsql
DB_HOST=pgsql
DB_PORT=5432
DB_DATABASE=task_assistant
DB_USERNAME=postgres
DB_PASSWORD=secret
```

Set `DB_PASSWORD` in `.env` before starting Compose if you do not want the default local password `secret`. PostgreSQL and Redis are published on localhost only.

Notes:
- The PHP image installs `pdo_pgsql`, Redis, and common extensions. It does not copy application code or run Composer during the image build; the project directory is bind-mounted.
- Nginx is published on port 80.

## API overview

Unauthenticated:
- `POST /api/register`
- `POST /api/login`
- `POST /api/login/google`

Authenticated with `Authorization: Bearer <token>`:
- Account, dashboard, tasks, habits, groups, shopping items, calendar events, chat messages, notifications

Example login:

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"you@example.com","password":"your-password"}'
```

API registration requires a password of at least 8 characters.

## Tests

The suite covers authentication, task and habit authorization, shared group-task access, group invitations, Google account-linking failure cases, chat XSS protections, habit streaks, and geographic distance.

PHPUnit is configured to use PostgreSQL. Create a dedicated database, enable `pdo_pgsql` in `php.ini` for the PHP CLI, then run:

```bash
php artisan test
```

or:

```bash
composer test
```

`php artisan test` starts a child PHP process, so a one-off `-d extension=pdo_pgsql` flag on the parent command is not inherited. If the extension is installed but not enabled in `php.ini`, run PHPUnit directly:

```powershell
php -d extension=pdo_pgsql vendor/bin/phpunit
```

To confirm the production frontend build:

```bash
npm run build
```

Default test connection values in `phpunit.xml`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5433
DB_DATABASE=task_assistant_testing
DB_USERNAME=postgres
DB_PASSWORD=testing
```

Example container for that configuration:

```bash
docker run -d --name cata-test-pgsql -e POSTGRES_PASSWORD=testing -e POSTGRES_DB=task_assistant_testing -p 5433:5432 postgres:16
```

Google and Ollama calls are mocked in the relevant tests.

## Known limitations

- Onboarding answers are stored, but the assistant and dashboard do not use those profile fields when ranking or suggesting work.
- Task ranking and reminder scheduling are not implemented.
- Habit location radius checks are available on the API complete endpoint and are not enforced by the web habit form.
- The personal task list and task API index return tasks created by the signed-in user. Other members see shared group tasks on the group page.
- Chat requires a reachable Ollama server. Google login and Calendar require configured OAuth credentials.
- `.env.example` and Docker Compose default to `APP_DEBUG=true` for local setup. Production deployments should set `APP_DEBUG=false`.
- `public/build` is not committed. Run `npm run build` before serving the production frontend.
- Composer metadata lists the MIT license. No separate license file is included.
- Vite 7 expects Node.js 20.19+ or 22.12+. The production build can still complete on Node 20.18 with an engine warning.

## License

Composer metadata lists the MIT license. No separate license file is included in this repository.
