# Architecture

## Request flow

```
Browser
  -> (shared hosting) root .htaccess rewrites everything to public/
  -> public/index.php (Laravel front controller)
  -> routes/web.php
       /, /about, policy pages -> HomeController / PageController -> Blade view
       auth routes (routes/auth.php) -> Breeze controllers -> Blade + Vite assets
  -> HTML response
```

## Layouts

- **Public site:** each page in `resources/views/frontend/` starts with `<x-frontend-layout>` and sets a `title` slot. The component (`app/View/Components/FrontendLayout.php` -> `resources/views/components/frontend-layout.blade.php`) extends `resources/views/layouts/frontend/app.blade.php`, which holds the `<head>`, preloader, top bar, navbar, footer and the static CSS/JS from `public/assets/`. Pages can push extra CSS with `@push('css')`. Theme overrides live in `public/assets/css/override.css`.
- **Breeze (auth and dashboard):** `layouts/app.blade.php` and `layouts/guest.blade.php` load `resources/css/app.css` and `resources/js/app.js` through `@vite`.

## Data

No app tables beyond Laravel's defaults: `users`, `password_reset_tokens`, `failed_jobs`, `personal_access_tokens`. Public pages never touch the database. Sessions and cache use files.

## Deployment model

The repo is uploaded to cPanel hosting as is: `vendor/` is in git, and `.htaccess.example` (copied to `.htaccess` at the project root) sends requests into `public/`. The server needs a `.env` with `APP_KEY` and database details. `npm run build` output (`public/build`) is not in git and must be built and uploaded if the auth pages are used.
