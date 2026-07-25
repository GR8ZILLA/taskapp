# Clarity — Project & Task Manager

A minimal Laravel 10 project manager with secure authentication, per-user projects, nested tasks, status filtering, and completion alerts.

## Local setup

```bash
composer install
copy .env.example .env
php artisan key:generate
php -r "touch('database/database.sqlite');"
php artisan migrate --seed
php artisan serve
```

SQLite means no database server, username, or password is required. The seeded demo login is `demo@example.com` / `password`; registration is also available.

Run tests with `php artisan test`.

## Included

- Form Requests validate project and task input.
- Policies return HTTP 403 for another user's project or task.
- Tasks support To Do, In Progress, and Done, with per-project filtering.
- Moving a task to Done shows an automated completion alert.
- Database write failures are logged and shown as friendly form errors.

The `.env` file and SQLite database are excluded from version control.
