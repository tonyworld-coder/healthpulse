# Verification — 2026-12-16

## Installed and actually exercised
- Project: C:/laragon/www/healthpulse
- PHP 8.4.28 NTS x64 isolated at `.tools/php/php.exe`, official PHP download SHA256 verified. Existing Laragon PHP 8.1.10 left unchanged.
- Existing Composer: C:/laragon/bin/composer/composer.phar 2.4.1, discovered and initially used. It is outdated and emitted PHP8.4 deprecations. Isolated project-local Composer 2.11.4 was subsequently downloaded with SHA256 verification before the later instruction to keep existing tools. No global Composer install/update occurred.
- Existing Node C:/Program Files/nodejs/node.exe 26.14.0, npm.cmd 11.1.0; no Node/npm installation or global update.
- Laravel 12.77.0; Breeze 2.4.3; Sanctum 4.5.0; spatie/laravel-permission 6.25.0; spatie/laravel-sluggable 3.8.1; intervention/image 3.11.10. Real installed vendor and composer.lock.
- Vite 7.3.8; Tailwind 3.4.19; Alpine 3.17.6; real node_modules/package-lock and public/build manifest.
- Composer validate succeeded; check-platform-reqs all succeeded.

## Tests actually run
`& ./.tools/php/php.exe artisan test --compact`: **49 passed, 212 assertions**, 27.39 seconds. Includes Breeze authentication/password/profile tests and public filtering, pagination, drafts/future publication, role enforcement, CRUD, unique slugs, image resizing/rejection/storage-failure preservation, private covers after unpublish, bookmark isolation/state, moderation, HTML escaping, contacts, duplicate subscriber handling, registration throttling, production seed guard, idempotent seed, Sanctum authentication. A later metadata-context correction was followed by another full run (see final report).

`npm.cmd run build`: successful Vite production build, 64 modules transformed.

SQLite migrations and seed succeeded: 7 categories, 8 tags, 12 published educational demo articles, local demo admin. SQLite is the configured `.env` runtime. MySQL 8.0.30 binaries exist but localhost:3306 refused connection (10061); no MySQL database or global server settings modified. `.env.example` documents requested local MySQL config; `.env.sqlite.example` documents actual independent fallback.

## HTTP and browser
Tested http://127.0.0.1:8000 using `php artisan serve --host=127.0.0.1 --port=8000 --no-reload`. GET /, /blog, combined search/category/tag filter, article detail, /bmi, /about, /contact, /login, /register, /up all returned 200. POST /newsletter without CSRF token returned 419.

Rendered Chromium screenshot visually reviewed for desktop homepage and calculator. Mobile 390px layout: scrollWidth=390, working menu expansion. Calculator 170cm / 65kg returned 22.5, Healthy weight; reset hid result. Browser login as local demo admin reached dashboard, admin dashboard showed 12 articles/7 categories, no browser errors recorded, logout returned home.

Temporary test server is stopped after checks; start locally with `.\start.ps1` or `& ./.tools/php/php.exe artisan serve --host=127.0.0.1 --port=8000`. No public deployment or GitHub publishing performed. Laragon Apache custom domain is not verified; its existing PHP8.1 must be changed by the operator before use, and web root must be public/.

Newsletter/contact persist locally only, not email delivery. No paid API/CDN dependency. Demo data is not clinically reviewed. Before deployment replace local demo credentials, configure secure environment/database/mail, and conduct independent security/editorial review.
