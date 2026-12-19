> Do not read unless the logs index points you here.

# 2026-12-19 Safe link fixes and known issues

## Done
- Commit `4328ac1`: six links to non-existent template files (`index.html`, `about.html`) now use `route('home')` and `route('about')`: the Home breadcrumb on about, privacy, return-refund and terms pages, the footer logo, and the home page About "Read More" button.
- README: added "Changelog: fixes applied" and "Known issues and security notes".
- AGENTS.md: documented the tasks, plans and logs convention and why it exists.
- `docs/project-analysis.md`: updated the dead-link issue.

## Files changed
- `resources/views/frontend/{about,index,privacy_policy,return_refund,terms_condition}.blade.php`, `resources/views/layouts/frontend/app.blade.php` (one link each).
- `README.md`, `AGENTS.md`, `docs/project-analysis.md`, `docs/logs/`.

## Result
- All five public pages return HTTP 200 and the fixed links resolve to real routes (checked with `php artisan serve`).

## Open issues (left for the owner)
- Open `/register`, committed `vendor/`, relative asset paths, about 46 other dead template links, unmerged `img` branch. See README "Known issues".
