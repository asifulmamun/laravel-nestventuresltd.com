# Nest Ventures Ltd website

The company website of **Nest Ventures Ltd** (nestventuresltd.com), a Dhaka business that supports entrepreneurs with investment, business consultancy, training, networking and mentoring.

It is a small Laravel 10 app. The public site is five Blade pages built from an HTML template (Bootstrap + jQuery): Home, About, Privacy Policy, Return and Refund Policy, and Terms and Conditions. Laravel Breeze login, register and profile pages are also included from the starter kit.

## Who made it and when

- Built by **asifulmamun** (all 40 commits on `main`).
- Started 2024-05-17; main build finished 2024-06-04.
- Last update 2025-04-19 (new address, logo and favicon).

## Changelog: fixes applied

| Date | Commit | Fix |
|---|---|---|
| 2026-12-19 | `4328ac1` | Six links pointed to template files that do not exist (`index.html`, `about.html`) and gave 404. The Home breadcrumb on the about and policy pages, the footer logo and the home page About "Read More" button now use `route('home')` and `route('about')`. |

## Known issues and security notes

No secrets (`.env`, keys, passwords, tokens) were found in the code or the git history. These issues are recorded but not changed, because each one is a decision for the owner:

- **Open registration:** `/register` lets anyone create an account, though the dashboard has no content.
- **`vendor/` is committed** (about 8,300 files, 77 MB). It makes shared-hosting upload easy but makes the repo heavy. History is left as it is.
- **Relative asset paths** (`assets/css/...`) work for the current one-level URLs but break on nested URLs.
- **About 46 dead template links** still point to files like `service-details.html`, `project-details.html`, `blog.html`, `contact.html` and `faq.html`, and several menu and social links are `#`. The newsletter form has no backend.
- **Unmerged branch `img`** has 3 commits from 2024-05-18 that add template images; `main` already has them.
- **`public/.htaccess` is tracked** even though `.gitignore` ignores `.htaccess`.
- **Template placeholder content** (sample testimonials, 2021 copyright) is still on the site.
- **No tests** for the public pages; only the Breeze tests exist.

## Tech stack

- PHP 8.1+ (tested with 8.3), Laravel 10.48, Laravel Breeze, Sanctum
- Public pages: static CSS/JS in `public/assets` (Bootstrap, jQuery, Owl Carousel)
- Auth pages: Vite 4, Tailwind 3, Alpine
- MySQL (only default Laravel tables; public pages need no database)
- `vendor/` is committed so the site can be uploaded to shared hosting without Composer

## Run it locally

You need PHP 8.1+ with the usual Laravel extensions. Composer, Node and MySQL are only needed for the optional steps.

1. Clone the repo:
   ```
   git clone https://github.com/asifulmamun/laravel-nestventuresltd.com.git
   cd laravel-nestventuresltd.com
   ```
2. Create the env file and app key:
   ```
   cp .env.example .env
   php artisan key:generate
   ```
3. Start the server:
   ```
   php artisan serve
   ```
4. Open http://127.0.0.1:8000. The public pages work now.

Optional, for login, register and dashboard:

5. Create a MySQL database and set `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD` in `.env`, then:
   ```
   php artisan migrate
   ```
6. Build the Vite assets used by the auth pages:
   ```
   npm install
   npm run build      # or: npm run dev
   ```
7. If you change PHP packages: `composer install`.

`package.json` also has helper scripts: `npm run serve` (clears caches, then serves) and `npm run serve_linux` / `serve_win` (serve on your LAN IP, port 8000).

## Deploy to shared hosting (cPanel)

1. Upload the whole project, `vendor/` included.
2. Copy `.htaccess.example` to `.htaccess` in the project root, so requests go to `public/`.
3. Create `.env` on the server with `APP_ENV=production`, `APP_DEBUG=false`, a new `APP_KEY` and the database details.
4. If the auth pages are used, run `npm run build` locally and upload `public/build`.

## Project layout

- Public pages: `resources/views/frontend/`
- Shared header, navbar and footer: `resources/views/layouts/frontend/app.blade.php`
- Routes: `routes/web.php`; controllers: `app/Http/Controllers/HomeController.php`, `PageController.php`
- Assets: `public/assets/` (theme overrides in `public/assets/css/override.css`)

## Docs

- [AGENTS.md](AGENTS.md): guide for AI agents and contributors
- [docs/project-analysis.md](docs/project-analysis.md): routes, stack, history and known issues
- [docs/architecture.md](docs/architecture.md) and [docs/structure.md](docs/structure.md)
- [docs/tasks/index.md](docs/tasks/index.md) and [docs/logs/index.md](docs/logs/index.md)
