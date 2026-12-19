# AGENTS.md

Main agent file for **laravel-nestventuresltd.com**, the Nest Ventures Ltd company website (Laravel 10, mostly static Blade pages). `CLAUDE.md` only links here.

## Read first
1. `README.md` for what the project is and how to run it.
2. `docs/project-analysis.md` for routes, stack and known issues.
3. `docs/architecture.md` and `docs/structure.md` only when you need them.
4. `docs/tasks/index.md` for open work. Do not read logs unless `docs/logs/index.md` points you to one.

## Skills
- `skills/task-log-manage/SKILL.md`: use when starting, updating or finishing a task, and when writing a log.

## Docs convention: tasks, plans and logs

The owner uses the same docs system across projects. Keep it going.

- **Plans** go in `docs/plans/`: one file per larger piece of work.
- **Tasks** go in `docs/tasks/`: one file per task (`T-XXX-slug.md`), listed in `docs/tasks/index.md` with status `todo`, `doing` or `done`. Prepare frontend and backend tasks before starting work.
- **Logs** go in `docs/logs/`: when a task finishes, it becomes a log (`YYYY-MM-DD-slug.md`: what was done, files changed, result, open issues) and gets a row in `docs/logs/index.md`.
- Logs and the logs index start with a **"do not read unless needed"** header. Do not open logs by default; open one only when the index or a task points to it.
- Over 20 done tasks or logs: move the oldest to an `archive/` folder with its own index.
- `skills/task-log-manage/SKILL.md` has the exact steps.

**Why:** every agent session starts cold. The task index tells the next agent what is open, and logs keep the history of decisions so nobody redoes or undoes work. The "do not read" header saves tokens, since agents read only the short index and open a log only when it matters. Every agent that finishes work must add its log, so the record stays complete.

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
