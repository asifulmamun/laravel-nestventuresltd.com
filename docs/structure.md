# Structure

Only project files are listed. Laravel framework defaults are grouped.

```
laravel-nestventuresltd.com/
├── AGENTS.md                 main agent file
├── CLAUDE.md                 links to AGENTS.md
├── README.md                 what it is, history, how to run
├── .htaccess.example         root rewrite to public/ for shared hosting
├── .env.example              Laravel default env
├── composer.json / .lock     Laravel 10, Breeze, Sanctum
├── package.json / .lock      Vite, Tailwind, Alpine; custom serve/clear scripts
├── vite.config.js, tailwind.config.js, postcss.config.js
├── app/
│   ├── Http/Controllers/
│   │   ├── HomeController.php       home page
│   │   ├── PageController.php       about and policy pages
│   │   ├── ProfileController.php    Breeze profile
│   │   └── Auth/                    Breeze auth controllers
│   ├── Models/User.php
│   └── View/Components/
│       ├── FrontendLayout.php       public site layout component
│       ├── AppLayout.php, GuestLayout.php (Breeze)
├── resources/views/
│   ├── frontend/                    index, about, privacy_policy, return_refund, terms_condition
│   ├── layouts/frontend/app.blade.php   public header, navbar, footer, assets
│   ├── components/frontend-layout.blade.php
│   ├── layouts/ (app, guest, navigation), auth/, profile/, components/ (Breeze)
│   └── dashboard.blade.php, welcome.blade.php (unused)
├── resources/css/app.css, resources/js/   Vite entry points (Breeze pages only)
├── routes/web.php, auth.php, api.php, channels.php, console.php
├── public/
│   ├── index.php, .htaccess, robots.txt, favicon.ico
│   └── assets/ css, js, fonts, img     template and brand assets
├── database/migrations              default Laravel tables
├── tests/                           Breeze tests only
├── vendor/                          committed Composer packages
├── skills/task-log-manage/SKILL.md  task and log workflow
└── docs/
    ├── project-analysis.md, architecture.md, structure.md
    ├── tasks/index.md               task table (empty)
    ├── plans/                       plans (empty)
    └── logs/index.md                work logs (do not read by default)
```
