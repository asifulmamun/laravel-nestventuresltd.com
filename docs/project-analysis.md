# Project analysis

Date of analysis: 2026-12-19. Branch analysed: `main` at `82cba7d`.

## What it is

The company website of **Nest Ventures Ltd** (nestventuresltd.com), a business in Banani, Dhaka that offers entrepreneurs investment support, business consultancy, training, networking and mentoring. It is a mostly static marketing site built on Laravel 10: five public pages rendered from Blade views, plus the Laravel Breeze login, register and profile pages that came with the starter kit.

The public design is a purchased HTML template (Bootstrap 5 + jQuery, an EnvyTheme template judging by the asset names and a commented-out EnvyTheme script) cut into Blade views. The footer credit says "Designed By EasySheba".

## Who made it and when

- All 40 commits on `main` are by **asifulmamun** (`asifulmamun@gmail.com`).
- First commit: 2024-05-17 (`init`). Main build: 2024-05-17 to 2024-06-04 (home page, about page, footer, policy pages, shared-hosting `.htaccess` fix "from exonhost").
- Last update: 2025-04-19 (address, newsletter text, new logo and favicon).
- Branch `img` holds 3 commits from 2024-05-18 that add template images and change `.gitignore`. They were never merged into `main` (the same images were added to `main` in other commits).

## Stack

| Part | Version / tool |
|---|---|
| PHP | ^8.1 (runs on 8.3) |
| Laravel | 10.48 (`composer.lock`) |
| Auth | Laravel Breeze 1.x (Blade), Sanctum 3 |
| Public pages CSS/JS | Static files in `public/assets` (Bootstrap, jQuery 3.5.1, Owl Carousel, Meanmenu, WOW, Odometer, Magnific Popup, Nice Select) |
| Auth pages CSS/JS | Vite 4 + Tailwind 3 + Alpine (`resources/css`, `resources/js`) |
| Database | MySQL by default (`.env.example`); only the default Laravel tables |
| Hosting | Shared cPanel hosting (root `.htaccess.example` rewrites to `public/`; `vendor/` is committed so no Composer is needed on the server) |

## Pages and routes

| URL | Route name | Controller | View |
|---|---|---|---|
| `/` | `home` | `HomeController@index` | `frontend/index.blade.php` |
| `/about` | `about` | `PageController@about` | `frontend/about.blade.php` |
| `/privacy-policy` | `privacy_policy` | `PageController@privacy_policy` | `frontend/privacy_policy.blade.php` |
| `/return-refund` | `return_refund` | `PageController@return_refund` | `frontend/return_refund.blade.php` |
| `/terms-condition` | `terms_condition` | `PageController@terms_condition` | `frontend/terms_condition.blade.php` |
| `/dashboard`, `/profile`, `/login`, `/register`, password and email-verify routes | Breeze | `Auth\*`, `ProfileController` | `auth/*`, `profile/*`, `dashboard` |
| `/api/user` | none | Sanctum closure | JSON |

The public pages have no database reads and no dynamic content. The "Book appointment" and similar buttons open external Google Forms.

## Checks run

- `php artisan route:list --except-vendor`: 25 routes.
- `php artisan serve` with a temporary `.env`: `/`, `/about`, `/privacy-policy`, `/return-refund`, `/terms-condition`, `/login` all returned HTTP 200.
- Secret scan of the working tree and all history (excluding `vendor/` and lock files): no `.env`, keys, passwords or tokens committed. `.env.example` holds only Laravel defaults.

## Known issues (recorded, not fixed)

1. **README was the stock Laravel README.** Replaced by a project README in this change.
2. **`vendor/` is committed** (about 8,300 files, 77 MB) because `/vendor` is commented out in `.gitignore`. This makes upload to shared hosting easy but makes the repo heavy and the dependencies hard to update safely.
3. **Asset paths are relative** (`assets/css/...` without a leading `/` or `asset()`). They work for the current one-level URLs but will break on any nested URL (for example `/services/web`).
4. **Leftover template links.** About 46 links still point to template files such as `service-details.html`, `project-details.html`, `blog.html`, `contact.html` and `faq.html`, or to `#` (Services, Projects, Blog menu items, social icons). The newsletter form has no backend. Fixed on 2026-12-19 (`4328ac1`): the 6 links to `index.html` and `about.html` now use the real routes. The footer service links to `about.html` and `privacy-policy.html` were left, because their target page is unclear.
5. **Public registration is open.** Breeze `/register` lets anyone create an account, but the dashboard does nothing. If accounts are not needed, the auth routes could be removed or registration closed.
6. **Two front-end systems.** Public pages use static Bootstrap files; Breeze pages use Vite + Tailwind. `public/build` is ignored, so the Breeze pages need `npm run build` before deploy (commit `60f346a` notes Vite did not work on the live server).
7. **`.gitignore` ignores `.htaccess`, but `public/.htaccess` is tracked** (it was added before the rule). Edits to it are still tracked; a new root `.htaccess` is not.
8. **Template filler content.** Testimonials and some team or blog content look like template placeholder text with sample names. The copyright line says 2021.
9. **No real tests.** Only the Breeze tests; nothing covers the public pages.
10. **Unmerged branch `img`.** Probably safe to delete after a check, since `main` already has the images.
