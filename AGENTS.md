# AGENTS.md

Main agent file for **laravel-nestventuresltd.com**, the Nest Ventures Ltd company website (Laravel 10, mostly static Blade pages). `CLAUDE.md` only links here.

## Read first
1. `README.md` for what the project is and how to run it.
2. `docs/project-analysis.md` for routes, stack and known issues.
3. `docs/architecture.md` and `docs/structure.md` only when you need them.
4. `docs/tasks/index.md` for open work. Do not read logs unless `docs/logs/index.md` points you to one.

## Skills
- `skills/task-log-manage/SKILL.md`: use when starting, updating or finishing a task, and when writing a log.

## Workflow
- Plans go in `docs/plans/`, tasks in `docs/tasks/` (one file each, listed in the index), logs in `docs/logs/`.
- Prepare frontend and backend tasks before starting work.
- When a task finishes, write a log and add it to `docs/logs/index.md`.

## Project rules
- Public pages live in `resources/views/frontend/` and use `<x-frontend-layout>` with a `title` slot. Shared header, navbar and footer are in `resources/views/layouts/frontend/app.blade.php`.
- Public page CSS/JS are static files in `public/assets/`; put style overrides in `public/assets/css/override.css`. Vite and Tailwind are used only by the Breeze auth and dashboard pages.
- Add a page: route in `routes/web.php` -> method in `PageController` -> view in `resources/views/frontend/` -> link in the navbar or footer.
- `vendor/` is committed on purpose for shared hosting. Do not remove it without the owner's agreement.
- Never commit `.env` or real credentials.
- Commit identity: name `asifulmamun`, email `asifulmamun@gmail.com`.

## Run
```
cp .env.example .env && php artisan key:generate
php artisan serve        # http://127.0.0.1:8000
```
