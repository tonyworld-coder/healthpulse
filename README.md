# HealthPulse

A real Laravel 12 educational health journal, with Blade, Breeze authentication, Tailwind CSS, role-based editorial administration, comments, bookmarks, contact submissions and newsletter-interest storage. All health copy is explicitly educational demo content, not clinically reviewed advice.

## Requirements

This Windows setup requires **PHP 8.4.28** at `.tools/php/php.exe`, Composer 2, Node 22 LTS (tested on v22.24.0) or 24 LTS or a compatible newer release, npm, and MySQL 8 or SQLite. PHP extensions: ctype, curl, dom, fileinfo, filter, gd, hash, intl, mbstring, openssl, pcre, PDO, session, tokenizer, xml, zip, and pdo_mysql or pdo_sqlite. See RUNBOOK.md for the full Windows/Laragon walkthrough.

## Existing installation: start without changing data

Run `./start.ps1`, or the exact working command:

```powershell
& ./.tools/php/php.exe -S 127.0.0.1:8080 -t public
```

Open `http://127.0.0.1:8080`. If another server already uses 8080, keep it; do not stop it. Do not overwrite `.env`, regenerate APP_KEY, reinstall dependencies, or seed an existing installation. `artisan serve` is only an optional alternative and is not the working launcher for this setup.

## Fresh installation setup only

Open PowerShell in `C:/laragon/www/healthpulse`. On this computer the system PHP is 8.1; use the isolated runtime instead:

```powershell
$php = "$PWD/.tools/php/php.exe"
& $php 'C:/laragon/bin/composer/composer.phar' install
npm.cmd install
npm.cmd run build
```

The `.tools` folder is local-only and ignored. On another machine with supported PHP/Composer, use `php` and `composer` normally. Dependencies are project-local; no global PHP configuration is changed. Never serve the project root.

### MySQL (requested configuration)

Start MySQL in Laragon. Create a new empty `healthpulse` database; do not reuse another application database. `.env.example` uses local development `root` with a blank password, never appropriate for production.

```powershell
Copy-Item .env.example .env
& $php artisan key:generate
& $php artisan migrate --seed
& $php artisan storage:link
& ./.tools/php/php.exe -S 127.0.0.1:8080 -t public
```

Visit `http://127.0.0.1:8080`. For Laragon Apache/Nginx, select PHP 8.2+ and configure the site document root as **C:/laragon/www/healthpulse/public**, not the project root. The portable NTS CLI runtime is not an Apache module. This project does not modify Laragon config.

### SQLite alternative

For independent local use when MySQL is stopped:

```powershell
Copy-Item .env.sqlite.example .env
if (!(Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File }
& $php artisan key:generate
& $php artisan migrate --seed
& $php artisan storage:link
& ./.tools/php/php.exe -S 127.0.0.1:8080 -t public
```

Do not overwrite an existing `.env` or database without a backup. `migrate --seed` preserves existing data; do not use `migrate:fresh` on a database you need.

## Accounts and permissions

Public registration creates only the User role. Users can comment (pending moderation), bookmark articles and manage their own profile. Editor can manage articles and moderate comments; Admin additionally manages categories/tags and reads private subscribers/contact submissions. Route middleware enforces roles server-side. Grant Editor deliberately through trusted administration, never public form input.

The local/testing seeder creates the explicitly requested demo account `admin@healthpulse.com` / `password123`. This is **local demo only**. The seeder skips demo content/accounts outside local/testing, and does not reset an existing password. Before deployment, remove or secure that account and run:

```powershell
& $php artisan healthpulse:admin
```

The command prompts for email/name and a hidden password of at least 12 characters. Existing-account resets require confirmation. Passwords are hashed; no generated real credentials are committed.

## Content and security

- Posts support drafts, scheduled publication, featured flag, unique stable slugs, category/tags, excerpt, plain-text body, metadata, disclaimer and optimized uploaded cover.
- Only published posts whose publication date has arrived are public. Comments/bookmarks cannot expose drafts. Covers are stored on the private local disk and served through a publication/role-checked route with no-store caching; unpublishing also hides the cover from public requests.
- JPEG/PNG/WebP uploads max 4 MB/6000px; decoded and re-encoded as WebP, scaled to max 1600x1000. SVG and executable uploads are rejected.
- Blade escapes content and metadata. Bodies are plain text, not rich HTML. CSRF protects web writes; forms validate server-side; login and submission throttles apply.
- Newsletter stores consented interest only; it does not send campaigns. Contact submissions are stored, not emailed. No pretend email delivery or paid API. Breeze password reset uses Laravel mail; local `MAIL_MAILER=log` records reset messages in storage/logs. Configure secure SMTP for real delivery.
- BMI calculates only in the browser, for adults 20+, with limitations. It is not a diagnosis and saves no measurements.
- GET `/api/user` is a real Sanctum-token protected profile endpoint. Tokens must be issued deliberately via the User model; there is no public token-issuing shortcut.

## UI refresh and view counts

The app keeps the existing Alpine/Tailwind stack. Larger touch controls, a green/white design, search, category pills, reading progress, back-to-top, a sticky desktop table of contents, dashboard cards, status badges and a categorical BMI gauge are included. Plain-text `##` or `###` headings create safe unique anchors; all body text stays escaped. Existing content and covers are not rewritten.

No view data existed in the original schema. The additive migration `2026_12_16_030000_create_article_daily_views_table.php` enables daily aggregate page-request counts. Back up the database first and coordinate migration before applying it; **never** use `migrate:fresh`, `refresh`, or seed on live data. Before this migration, pages display truthful “Not enabled”/empty states and keep working. Afterward, successful article GET requests increment counters (including repeat visits and automated requests); HEAD requests do not. No IP, visitor ID or BMI measurement is stored. Weekly ranking uses Monday through today in the application timezone, only published articles, and no historical backfill. Total views cover retained articles since tracking began, not unique readers.

## Verification

```powershell
& $php artisan test
& $php artisan route:list
npm.cmd run build
& $php 'C:/laragon/bin/composer/composer.phar' check-platform-reqs
```

Tests force APP_ENV=testing, DB_CONNECTION=sqlite, DB_DATABASE=:memory: and a blank DB_URL in phpunit.xml. A fail-closed bootstrap rejects unsafe settings or a cached application configuration; the test case checks the resolved database before RefreshDatabase and removes other connections. Inspect inherited DB variables and clear config cache before testing. Tests use disposable in-memory SQLite, not your real database. Feature tests cover public rendering/filtering, private drafts/scheduling, validation, auth/RBAC, CRUD, upload resizing, moderation/bookmarks, duplicate subscriptions, contacts, seed idempotence and Sanctum. Breeze adds authentication/profile tests. See VERIFICATION.md for the separately recorded verification baseline and RUNBOOK.md for safe commands. Re-run tests and browser QA after any changes; older results are not evidence for the refreshed UI.

## Deployment checklist

Use supported patched PHP/Node; `composer install --no-dev --optimize-autoloader`, `npm ci && npm run build`; deploy only public as web root, keep `.env`, `.tools`, source and storage private. Set APP_ENV=production, APP_DEBUG=false, HTTPS APP_URL, SESSION_SECURE_COOKIE=true, unique database credentials and mail transport. Keep the APP_KEY private and stable. Back up DB/uploads, migrate carefully, link storage, run `php artisan optimize`, provision a secure admin, remove demo credentials/content, and perform editorial/legal/privacy review. Store only data needed; define retention and deletion processes before real public use.
