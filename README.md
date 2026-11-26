# TaskFlow: demo web app for QA testing

TaskFlow is a small task manager built with **Laravel 13 (PHP 8.4)**, Blade and Tailwind CSS. It exists to give QA agents realistic flows to test: authentication, CRUD, search and filters, pagination, authorisation rules, modals, validation errors and empty states.

Tests use **Pest 5**: HTTP feature tests plus **browser tests** that drive a real Chromium through Playwright (`pestphp/pest-plugin-browser`).

---

## Quick start

Requirements: PHP 8.3+ (with `pdo_sqlite`), Composer, Node 20+.

```bash
composer install
npm install
npx playwright install chromium     # browser for Pest browser tests

cp .env.example .env                # Windows: copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed    # SQLite database with demo data
npm run build

php artisan serve                   # http://localhost:8000
```

### Demo accounts

All demo accounts use the password `password`.

| Email               | Role   | Data                                      |
|---------------------|--------|-------------------------------------------|
| `admin@example.com` | Admin  | 3 projects, 20 tasks (some overdue)       |
| `demo@example.com`  | Member | 3 projects, 20 tasks (some overdue)       |
| `empty@example.com` | Member | No data, for testing empty states         |

Run `php artisan migrate:fresh --seed` at any time to reset to this state.

---

## Features

| Area             | What you can test |
|------------------|-------------------|
| **Registration** | Name, email, password + confirmation, terms checkbox. Password needs 8+ characters with a letter and a number. The email must be unique. |
| **Login**        | Remember me, "redirect to intended page", generic error message, **lockout after 5 failed attempts**, show/hide password toggle. |
| **Password reset** | Forgot password → reset link → new password. In demo mode (`SHOW_RESET_LINKS=true`) the link is **shown on screen** instead of emailed, so agents can finish the flow. The same message appears whether or not the email exists. |
| **Profile**      | Update name/email, change password (needs current password), delete account (password confirmation in a modal). |
| **Dashboard**    | Clickable stat cards (total / to do / in progress / done / overdue), completion bar, overdue / upcoming / recent lists, empty state. |
| **Tasks**        | Create / view / edit / delete (confirm modal). Mark done / reopen from the list or detail page. Search, filter by status, priority, project or overdue, sort 5 ways, paginate (10 per page). |
| **Projects**     | CRUD, colour picker, per-user unique names, progress per project, "Add task" pre-selects the project. Deleting a project keeps its tasks. |
| **Admin**        | `/admin/users` (admins only): search users, promote or demote admins. Admins can't demote themselves. |
| **Security**     | CSRF on every form, users can only see their own data (403 otherwise), custom 403 / 404 / 419 pages. |
| **Responsive**   | Mobile hamburger menu below the `md` breakpoint. |

### Routes

```
GET  /                         landing page
GET  /register  /login  /forgot-password  /reset-password/{token}
POST /logout
GET  /dashboard
GET  /tasks?search=&status=&priority=&project=&sort=&overdue=1&page=
GET  /tasks/create   /tasks/{id}   /tasks/{id}/edit
PATCH /tasks/{id}/toggle
GET  /projects   /projects/create   /projects/{id}   /projects/{id}/edit
GET  /profile
GET  /admin/users?search=
```

Run `php artisan route:list --except-vendor` for the full list.

---

## Selectors for QA agents

Every interactive element has a stable **`data-testid`**. Prefer these over CSS classes or text. A few examples:

| Element | `data-testid` |
|---|---|
| Login form / submit | `login-form` / `login-button` |
| Register submit | `register-button` |
| Field error | `error-<field id>` (e.g. `error-email`, `error-title`) |
| Flash messages | `flash-success`, `flash-error` |
| Main nav | `nav-dashboard`, `nav-tasks`, `nav-projects`, `nav-admin` |
| User menu / logout | `user-menu-button`, `logout-button` |
| Task row / toggle / status | `task-row-<id>`, `toggle-task-<id>`, `task-status-<id>` |
| Task filters | `search-input`, `filter-status`, `filter-priority`, `filter-project`, `sort-select`, `clear-filters` |
| Result count / pagination | `results-count`, `pagination-summary`, `pagination-next`, `pagination-prev` |
| Delete modals | `delete-task-button` → `delete-task-confirm` / `delete-task-cancel` (same for `delete-project`, `delete-account`) |
| Dashboard stats | `stat-total-value`, `stat-overdue-value`, `completion-percent` |
| Demo reset link | `demo-reset-link` |
| Error pages | `error-code`, `error-title` |

Form inputs also have `id` and `name` attributes that match the field name (`email`, `password`, `title`, …).

---

## Running the tests

```bash
./vendor/bin/pest                       # everything (91 tests)
./vendor/bin/pest --testsuite=Feature   # HTTP-level tests (fast)
./vendor/bin/pest --testsuite=Browser   # real Chromium via Playwright
./vendor/bin/pest --testsuite=Browser --headed   # watch the browser
./vendor/bin/pest --parallel            # faster on multi-core machines
```

Browser tests start the app in-process against an in-memory SQLite database, so you don't need `php artisan serve` for them. Run `npm run build` first, because the pages load the compiled assets. When a browser test fails, a screenshot is saved to `tests/Browser/Screenshots/` (git-ignored).

```
tests/
├── Pest.php                       # shared setup + user() / browserLogin() helpers
├── Feature/                       # HTTP tests: auth, profile, tasks, projects, dashboard, admin
└── Browser/                       # end-to-end flows in Chromium
    ├── AuthenticationTest.php     # register, login/logout, errors, password toggle, reset flow
    ├── TaskManagementTest.php     # task CRUD, toggle, search/filters, pagination, 403/404
    └── ProjectAndProfileTest.php  # projects, profile, password, delete account, dashboard, admin, mobile
```

---

## Configuration notes

- `SHOW_RESET_LINKS=true` turns on demo mode for password reset. **Never enable it in production.**
- `MAIL_MAILER=log`: any mail that is sent goes to `storage/logs/laravel.log`.
- The database is SQLite (`database/database.sqlite`).
