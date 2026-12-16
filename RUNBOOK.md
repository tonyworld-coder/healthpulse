# HealthPulse — Complete Beginner Windows Runbook

**Setup facts for this delivered installation**

- **Required setup runtime: PHP 8.4.28**, at `.tools/php/php.exe`; PHP 8.1 is not suitable. This is the reproducible runtime for this delivery, not a claim that Laravel universally requires exactly this patch version.
- **Main working launch:** from `C:/laragon/www/healthpulse`, run `.\.tools\php\php.exe -S 127.0.0.1:8080 -t public` and open http://127.0.0.1:8080 .
- Tony reported that `php artisan serve` failed with **"Failed to listen on 127.0.0.1:8000"** on this computer. Do not keep retrying it as the main setup. It is an alternative only; the cause of that failure has not been established.
- Local demo admin: `admin@healthpulse.com` / `password123`.
- Tony confirmed that **"My First Health Tip"** was created and published successfully. Preserve that article and all other existing content; do not reseed or reset the existing database to reproduce the check.

Choose ONE starting point:

- **PART A — For a new person:** a brand-new Windows computer with nothing installed. Complete Step 0, then Steps 1–10 in order.
- **PART B — For Tony now:** the existing project and installed tools. Skip Part A; install project dependencies, migrate safely, build and verify. Do not reinstall tools or recreate the application.

This guide explains what to type, where to type it, and what success looks like. Windows installations differ: if a check fails, stop at that step and use the matching fix rather than copying more commands. No guide can guarantee zero installation errors. Actual executed results belong in VERIFICATION.md (in this project folder).

## PART A — For a new person with a brand-new Windows computer

### Before starting: how to use this guide

1. Connect to the internet. Use a supported Windows installation. In **Settings → System → About**, check **System type**. The typical PC uses x64 installers; an ARM computer needs matching supported installers rather than blindly using x64 downloads.
2. A **terminal** is a window where commands are typed. Press Start, type **Windows PowerShell**, and open it normally. Do not use Administrator unless a trusted installer specifically requires it.
3. Copy only the command inside a code box, not the three backticks or a PS C:> prompt. Press Enter after each command. Wait for the prompt to return before entering the next one.
4. Unless a box says SQL or dotenv, commands below are for **PowerShell**. Do not paste them into the browser address bar, PHP console or MySQL prompt.
5. A **folder path** names a location on the computer. These PowerShell commands use forward slashes, which work for these Windows paths. **PATH** is Windows' list of folders searched for programs; it is not your project folder.
6. After installing tools, close and reopen PowerShell and VS Code so they see the new PATH. Never erase existing PATH entries, disable antivirus/TLS, or delete lockfiles to hide errors.

### Step 0 — Install and verify the tools from zero

Install in this order. Download only from the official links. Some Laragon bundles include tools already; check their version first rather than installing a second copy. Review Laragon's current license terms; this guide does not authorize a purchase.

#### 0.1 Git — source-code history

- Download: https://git-scm.com/install/windows
- Choose the Windows installer matching your computer, open the downloaded file and follow its installer.
- Keep the option allowing Git from the command line and third-party software. Other defaults are suitable for this local setup; no GitHub account is needed just to run a delivered ZIP.
- Open a NEW PowerShell window and run:

```powershell
git --version
where.exe git
```

**Success:** a line beginning with git version and an installed path. If not found, reopen the terminal; if still missing, rerun the installer and select command-line PATH integration.

#### 0.2 Laragon — PHP and local database/server tools

- Download: https://laragon.org/download
- Installation help: https://laragon.org/docs/install
- Open the installer, choose **C:/laragon**, and complete installation. Open Laragon from Start.
- Use **Menu → PHP → Version** to select **PHP 8.4.28** for this project. If absent, use **Menu → Tools → Quick add** to add the required PHP release. If the exact version is not listed, obtain it only from the official PHP Windows archive (https://windows.php.net/downloads/releases/archives/), verify the published SHA256, and follow Laragon’s documented PHP-add procedure; do not guess a download filename. For a new Apache installation use its compatible thread-safe build; the delivered project-local runtime is for CLI use. If you cannot verify the package, stop and ask for installation help. Do not select PHP 8.1. Menus may differ slightly by release; official operations: https://laragon.org/docs/operations .
- On this NEW machine, use **Menu → Tools → Path → Add Laragon to Path** if available, then reopen PowerShell. Alternatively open Laragon's Terminal and enter powershell to use this guide's command syntax with Laragon's tool paths.
- Check:

```powershell
php --version
where.exe php
php --ini
php -m
mysql --version
```

**Success:** PHP reports 8.4.28; the loaded configuration is shown; modules are listed. MySQL prints its client version if installed (this does NOT prove its server is running). Laragon itself is a desktop app: check its displayed version/About screen, not an invented laragon --version command. PHP and MySQL are its command-line component checks.

If MySQL is missing, add it through Laragon's Quick add if you intend to use MySQL. The default SQLite route in Step 5 does not need MySQL or Apache running. You can still install Laragon for its PHP tooling.

**PHP extension checkpoint:** the project needs GD for images and PDO drivers for the chosen database; tests also need PDO SQLite. Run php -m and look for curl, fileinfo, gd, mbstring, openssl, PDO, pdo_mysql, pdo_sqlite and zip. Laravel also requires Ctype, DOM, Filter, Hash, PCRE, Session, Tokenizer and XML (many are built in). Enable Exif for image orientation where available.

To enable a missing DLL extension:

1. Run php --ini and note **Loaded Configuration File**. Open THAT file in Notepad; first save a backup alongside it with a different name.
2. Find its existing extension line, for example ;extension=gd. Remove the leading semicolon to make it extension=gd. Do not add duplicate lines.
3. Repeat only for the missing extensions. Save; rerun php -m. Restart Apache if you use it. CLI and Apache can use different PHP/configuration files.
4. If PHP says it cannot load a DLL, check extension_dir points to that PHP installation's ext folder. Use matching files from the PHP distribution, not random DLL downloads.
5. If no configuration is loaded, find php.ini-development beside the selected php.exe, copy it to php.ini in that folder, enable the required extensions there, then rerun php --ini.

If PHP reports a missing Visual C++ runtime, use Microsoft's official guidance: https://learn.microsoft.com/en-us/cpp/windows/latest-supported-vc-redist . Match your PHP architecture. Do not download standalone runtime DLLs from other sites.

#### 0.3 Composer — PHP package installer

- Download/help: https://getcomposer.org/doc/00-intro.md#installation-windows
- If composer --version already works through Laragon, keep that installation.
- Otherwise download **Composer-Setup.exe** from the official page, open it, and when asked for PHP select the php.exe inside the PHP 8.4.28 folder under **C:/laragon/bin/php/**. Use the exact folder discovered above, not an example version name.
- Keep normal PATH integration; leave proxy settings alone unless your network administrator provided them. Finish and reopen PowerShell.

```powershell
composer --version
where.exe composer
composer diagnose
```

**Success:** Composer prints its version; diagnostic checks can reach package servers. Read warnings instead of ignoring them. If PHP is wrong, correct the selected PHP/PATH before installing packages.

#### 0.4 Node.js LTS and npm — browser asset tools

- Download: https://nodejs.org/en/download
- Select **Windows**, the architecture matching your PC, and a supported **LTS** release (not an Alpha/Nightly). Choose the **.msi Windows Installer**. Node 24 or 26 LTS is suitable for this project's toolchain; do not select obsolete Node 20 for a new setup.
- Run the installer. Keep **npm package manager** and **Add to PATH** selected. Extra native-build tooling is not needed merely to run this project's normal Vite build.
- Reopen PowerShell:

```powershell
node --version
npm.cmd --version
where.exe node
where.exe npm
```

**Success:** both print version numbers. npm.cmd is the Windows launcher for the same npm program; it avoids PowerShell blocking npm.ps1. Do not loosen execution policy for this.

#### 0.5 VS Code — edit project files

- Download: https://code.visualstudio.com/download
- Windows installation help: https://code.visualstudio.com/docs/setup/windows
- Select the Windows **User Installer** matching your system. Run it and enable **Add to PATH**; adding **Open with Code** to the Explorer menu is optional.
- Reopen PowerShell:

```powershell
code --version
```

**Success:** version/build information appears. If not found, reopen the terminal or use Start → Visual Studio Code → File → Open Folder while repairing its PATH option.

**Step 0 finished when:** Git, PHP, Composer, Node, npm and VS Code checks work. Check Laragon's version in its UI and MySQL's version if using MySQL. Do not continue past a broken PHP/Composer check.

### Step 1 — Obtain and open the EXISTING HealthPulse source

Ask the project owner for the delivered HealthPulse source folder/ZIP. There is no published HealthPulse repository URL assumed in this guide. Installing tools alone does not download the app. Do not run laravel new or composer create-project: that creates a different blank application.

1. In File Explorer, open **C:/laragon/www**.
2. Extract the supplied ZIP into a folder named **healthpulse**. If the archive creates an extra nested folder, move the source contents so **artisan** is directly inside **C:/laragon/www/healthpulse**.
3. Include hidden example files and lockfiles. Do not copy someone else's private .env, real database, tokens or account secrets. A clean delivery can omit vendor and node_modules; the next steps install them.
4. In PowerShell:

```powershell
Set-Location C:/laragon/www/healthpulse
Get-ChildItem -Force
Test-Path artisan
code .
```

**Success:** True and files including composer.json, composer.lock, package.json, package-lock.json, .env.example, .env.sqlite.example, plus app/database/resources/routes/public. If source is missing, obtain it from the owner; do not invent a clone URL.

### Step 2 — Create a private local settings file

Use SQLite for the simplest first successful run. MySQL instructions are an explicit alternative in Step 5.

```powershell
if (-not (Test-Path .env)) { Copy-Item .env.sqlite.example .env }
code .env
```

In VS Code, confirm APP_ENV=local, APP_DEBUG=true, APP_URL=http://127.0.0.1:8080 and DB_CONNECTION=sqlite. The example leaves DB_DATABASE commented out so the default is database/database.sqlite. Keep MAIL_MAILER=log and the delivered session/cache settings. Press **Ctrl+S** to save.

**Success:** the file is named exactly .env, not .env.txt. Never upload this file to GitHub or paste its contents publicly. If it already exists, preserve it and understand its database settings before continuing; do not overwrite another installation.

### Step 3 — Install PHP dependencies with Composer

From the same project folder, run separately:

```powershell
composer install
composer check-platform-reqs
php artisan --version
```

**Success:** install finishes without an error exit; platform checks succeed; Artisan reports Laravel. Initial downloads can take several minutes. vendor/autoload.php should now exist. Keep composer.lock; do not use composer update or --ignore-platform-reqs to bypass a compatibility failure. Do not rerun Breeze scaffolding over this app. Avoid composer run setup on an existing installation: it includes key generation, not just dependency installation.

### Step 4 — Install frontend dependencies with npm

```powershell
npm.cmd install
```

**Success:** command finishes and node_modules exists. Keep package-lock.json. If an audit warning appears, record it for review; do not blindly run npm audit fix --force. Installation alone does not create the finished CSS/JS; Step 8 does that.

### Step 5 — Prepare ONE database option

#### Option 1 — SQLite (recommended first run; tested local setup)

SQLite keeps the database in one local file; no separate database server or password is needed. Confirm Step 2's SQLite settings, then run:

```powershell
if (-not (Test-Path database/database.sqlite)) { New-Item -ItemType File -Path database/database.sqlite | Out-Null }
php artisan config:clear
Test-Path database/database.sqlite
```

**Success:** True. The file can be empty before migrations. Never overwrite an existing database file. Continue to Step 6; skip Option 2.

#### Option 2 — MySQL (only if deliberately choosing it)

MySQL was not reachable during the original local verification. These are setup instructions, not a claim this computer's MySQL was tested. Changing database settings does not transfer SQLite data.

1. Open Laragon and start MySQL. **Start All** can also start Apache, but this guide's direct PHP server route does not need Apache. If a service fails, read its error rather than killing unknown processes.
2. Open Laragon's Terminal and run this command (if using this guide's PowerShell syntax, enter powershell first):

```powershell
mysql -h 127.0.0.1 -P 3306 -u root -p
```

3. At the password prompt, enter the local MySQL account's actual password. Typing is invisible. Press Enter without a password ONLY if your fresh installation actually uses a blank password. Do not guess/reset an existing account's credentials.
4. Only after the mysql> prompt appears, run these **SQL** lines:

```sql
CREATE DATABASE IF NOT EXISTS healthpulse CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
SHOW DATABASES LIKE 'healthpulse';
EXIT;
```

5. Edit existing entries in .env (do not append duplicates):

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=healthpulse
DB_USERNAME=root
DB_PASSWORD=
```

Set the real port/password. The blank password shown is ONLY a possible local example, never a production recommendation. Save and run php artisan config:clear. **Success:** database creation is confirmed and the next migration connects successfully. phpMyAdmin is optional, not required; if desired, use Laragon Quick add and a release compatible with the chosen PHP.

### Step 6 — Generate the key ONCE for this new installation

Open .env and check APP_KEY. Only when its value is empty, run:

```powershell
php artisan key:generate
```

**Success:** application key set successfully. Do not share it. If already populated, skip this command. Regenerating an existing key is not a fix for ordinary errors.

### Step 7 — Create tables and local demo content

A **migration** creates/updates database tables. A **seed** adds demonstration data. Confirm this is your new local database, then:

```powershell
php artisan migrate --seed
php artisan migrate:status
```

**Success:** migrations show Ran; demo data includes 7 categories, 8 tags and 12 articles. If you see a production-environment warning, STOP and inspect APP_ENV instead of forcing it.

Demo admin (local demonstration only):
- Email: admin@healthpulse.com
- Password: password123

Never run migrate:fresh, db:wipe or reset migrations on valued data. Do not run demonstration seeds on a public site. Use php artisan healthpulse:admin for the interactive admin bootstrap when appropriate. Secure known demo accounts before public access.

### Step 8 — Build the browser files and understand uploads

```powershell
npm.cmd run build
Test-Path public/build/manifest.json
```

**Success:** Vite finishes building and the check returns True. You do not need a separate npm run dev window when using these built files.

Article covers are private, served through /media/articles/{article} with publication/role checks. Do not move them into public storage. The optional php artisan storage:link command links public storage for files intentionally made public; it is NOT required for protected covers. If the link already exists, preserve it and actual uploads.

### Step 9 — Verify before starting the browser

```powershell
composer check-platform-reqs
php artisan migrate:status
php artisan route:list
code phpunit.xml
```

Tests rebuild their selected database. Before running them, verify phpunit.xml and any .env.testing select only SQLite :memory:, never an application file or MySQL database. Inherited process variables can override configuration, so the next command must produce no STOP error. It checks names without displaying secret values. If it stops, do not continue; use a clean terminal or get help without changing permanent environment settings.

```powershell
Get-ChildItem Env:APP_ENV,Env:DB_CONNECTION,Env:DB_DATABASE,Env:DB_URL -ErrorAction SilentlyContinue | ForEach-Object { throw ('STOP: inherited ' + $_.Name + ' may override test isolation. Use a clean terminal or ask for help; do not run tests yet.') }
```

**Checkpoint: only if no STOP/error appears**, continue with:

```powershell
php artisan config:clear
php artisan test --compact
```

**Success:** platform checks pass, migrations show Ran, routes are listed, tests pass. The delivered baseline had 49 tests / 212 assertions; exact counts can change as features/tests are added. A test failure is not fixed by deleting the application database.

### Step 10 — Start HealthPulse, sign in and use it

```powershell
php -S 127.0.0.1:8080 -t public
```

**Success:** the terminal prints the local server address and stays busy. Leave this window open; that is normal. Open Edge/Chrome and type:

- Homepage: http://127.0.0.1:8080
- Login: http://127.0.0.1:8080/login
- Admin: http://127.0.0.1:8080/admin

Use Step 7's local demo account. Open Articles, create a draft, choose category/tags, add a permitted cover, then review before publishing. Test search, comments/moderation and your own bookmarks. Normal registration must NOT grant Admin privileges. Check contact/subscriber screens for saved records; these forms do not send campaigns or messages. Demo articles are educational, not clinically reviewed advice. The BMI feature is not a diagnosis.

Stop the server with **Ctrl+C** in its terminal. To reopen tomorrow, open PowerShell, enter the project folder, and rerun the direct PHP command; you do not need to repeat installs/seeding. 127.0.0.1 means this computer, not your phone or a public website.

The optional healthpulse.test domain needs separately verified Laragon Apache/PHP and a document root of **C:/laragon/www/healthpulse/public**, not the project root. First get the address above working; do not guess at virtual-host configuration.

### Alternative launcher — not the main command on Tony’s computer

On a computer where it works, `php artisan serve --host=127.0.0.1 --port=8080` is an alternative. On Tony’s computer, select the local PHP with `& $php artisan serve --host=127.0.0.1 --port=8080` only if deliberately testing that alternative. If it fails to listen, return to the documented direct `-S` command. Do not start two servers on the same port or disable protections to force a listener.

### If you get stuck — exact recovery checks

#### “php is not recognized” or PHP is too old

1. Close/reopen PowerShell. Run where.exe php and php --version.
2. In Laragon select PHP 8.4.28, open a fresh Laragon Terminal and run powershell. Retry both checks.
3. For normal PowerShell on a NEW PC, use Laragon's **Tools → Path → Add Laragon to Path** and reopen it. Do not replace the entire Windows PATH.
4. If still missing, locate php.exe inside **C:/laragon/bin/php/** in Explorer. You can run it with PowerShell's & followed by its quoted full path. Select that SAME PHP for Composer.
5. On Tony's existing computer, use Part B's already prepared project-local PHP instead; do not change global PHP.

#### “composer not found”

1. Run where.exe composer in a NEW terminal. If it returns a path, run composer --version there.
2. If absent on the new PC, rerun the official Composer installer with the correct PHP path and PATH integration; reopen the terminal.
3. If Laragon supplies **C:/laragon/bin/composer/composer.phar**, verify its existence before using php C:/laragon/bin/composer/composer.phar --version. Do not assume every PC has this path.
4. Tony must use Part B's existing Composer path, not reinstall or switch to another download.

#### “Address already in use” / port 8080 is busy

Do not kill an unknown program. Stop only your own previous server with Ctrl+C. Otherwise edit APP_URL in .env to http://127.0.0.1:8081, save, then:

```powershell
php artisan config:clear
php -S 127.0.0.1:8081 -t public
```

Open http://127.0.0.1:8081 (including :8081). If that port is busy, choose another unused port consistently. Apache's port 80 conflict does not require stopping unrelated software to use this route.

#### “SQLSTATE Access denied” / “Connection refused”

- **Access denied:** MySQL answered but rejected the account. Test Step 5's MySQL login with the same host, port and account. Correct DB_USERNAME/DB_PASSWORD in .env using known credentials; quote a password containing spaces or # according to dotenv syntax. Do not share the password in screenshots.
- **Connection refused:** MySQL is stopped or listening on a different port. Check Laragon's service and port. Do not reset passwords for a stopped server.
- **Unknown database:** create the intended healthpulse database through Step 5; do not select a different person's database.
- After fixing settings: php artisan config:clear, then php artisan migrate:status.
- For a NEW empty install only, SQLite Option 1 avoids the MySQL dependency. Do not silently switch an existing database; it makes existing records appear missing and does not migrate them.

#### “Vite manifest not found” or unstyled pages

From the folder containing package.json:

```powershell
npm.cmd install
npm.cmd run build
Test-Path public/build/manifest.json
```

Fix the first build error if the result is not True. Reload the browser after success. If a stale public/hot file points to an old dev server, first confirm no Vite development server is intended; rename that marker to keep a backup, then reload. Do not delete source files or lockfiles. Never put secrets in browser-visible VITE_* settings.

#### Other common problems

- **Could not open input file: artisan:** wrong folder. Run Set-Location C:/laragon/www/healthpulse, then Test-Path artisan.
- **vendor/autoload.php missing:** Composer installation did not finish; rerun Step 3 and fix its first error.
- **could not find driver / missing extension:** repeat Step 0's PHP configuration check; enable PDO SQLite/MySQL as appropriate. Never bypass platform checks.
- **npm.ps1 cannot be loaded:** use npm.cmd, not a weaker execution policy. If Node is not found, reopen the terminal and check the installer PATH option.
- **SQLite file missing:** confirm DB_CONNECTION=sqlite and the intended database path. Only create a file for a genuinely new empty database; restore missing valued data from backup instead.
- **No application encryption key:** Step 6, only if APP_KEY is empty. Do not overwrite an existing key.
- **419 Page Expired:** refresh the form, use the same hostname and browser session, check session storage and key. Never disable CSRF checks.
- **500 error:** inspect the latest error in storage/logs/laravel.log locally; remove secrets before sharing an excerpt. Do not repeatedly reinstall everything.
- **Storage-link privilege error:** optional for these covers. Do not delete the underlying storage folder; inspect Windows symlink permissions if public storage is actually needed.
- **Draft cover returns 403/404:** privacy may be intentional; check article publication status or authorized editorial login and the private file.
- **Password reset email missing:** MAIL_MAILER=log records messages locally. Real delivery requires configured/tested mail transport. Never publish reset links from logs.
- **Fresh Windows still blocked:** save the exact failed command and first error, note your PHP/Composer/Node versions, and ask for help with that evidence—not the complete private .env.

## PART B — For Tony now: use existing tools, finish and verify

**Do not repeat Part A.** Work only in **C:/laragon/www/healthpulse**. Keep the existing .env, APP_KEY, SQLite database, accounts and uploaded files. Do not rerun demo seeds or a fresh/reset migration. Do not run composer run setup.

The command paths below intentionally use the already installed Composer and npm. The existing project-local PHP avoids changing Laragon's older global PHP. & tells PowerShell to run a program whose path is in a variable. These variables exist only in this terminal.

### B1 — Select the existing tools (no installation)

```powershell
Set-Location C:/laragon/www/healthpulse
$php = 'C:/laragon/www/healthpulse/.tools/php/php.exe'
$composer = 'C:/laragon/bin/composer/composer.phar'
$npm = 'C:/Program Files/nodejs/npm.cmd'
$env:Path = 'C:/laragon/www/healthpulse/.tools/php;C:/Program Files/nodejs;' + $env:Path
& $php --version
& $php $composer --version
& $npm --version
```

The PATH addition is only for this PowerShell process and its children; it preserves existing entries and is not a global configuration change. It helps package scripts find the same PHP/Node. No isolated newer Composer is selected.

### B2 — Install project dependencies

Run each command separately; if one fails, stop and read its error:

```powershell
& $php $composer install --no-interaction
& $npm install
```

These are composer install and npm install using exact installed paths. They install this project's packages, not new global tools. Keep both lockfiles. Existing Composer may emit PHP compatibility deprecations: report them separately from the actual command exit result; do not silently replace Composer or hide errors.

### B3 — Preserve data and run non-destructive migrations

**Before copying or migrating:** inspect .env locally (never paste its secrets), any cached configuration and process-level DB_CONNECTION, DB_DATABASE and DB_URL. Confirm the effective connection is SQLite and its exact file is C:/laragon/www/healthpulse/database/database.sqlite. A different SQLite file also requires a different backup. If there is any override or uncertainty, STOP and get the effective file path verified before proceeding.

Stop only a HealthPulse server you started with Ctrl+C, and ensure no other process is writing this database. Do not stop someone else's server automatically. Check for SQLite sidecar files:

```powershell
$sidecars = @('database/database.sqlite-wal', 'database/database.sqlite-shm', 'database/database.sqlite-journal') | Where-Object { Test-Path $_ }
if ($sidecars) { throw 'STOP: SQLite sidecar files exist. Do not delete them. Ask for a consistent SQLite backup before migrating.' }
```

If that check stops, do not continue. Otherwise copy the confirmed, inactive database to a private backup folder:

```powershell
$backup = Join-Path $env:LOCALAPPDATA ('HealthPulseBackups/' + (Get-Date -Format 'yyyyMMdd-HHmmss'))
New-Item -ItemType Directory -Path $backup -Force | Out-Null
Copy-Item database/database.sqlite (Join-Path $backup 'database.sqlite') -ErrorAction Stop
if ((Get-FileHash database/database.sqlite).Hash -ne (Get-FileHash (Join-Path $backup 'database.sqlite')).Hash) { throw 'STOP: backup copy does not match the source.' }
```

**Checkpoint:** no errors, and matching hashes confirm this copy matches the stopped source (not a full database-integrity test). Keep the backup private; it contains account/contact data. Only then run:

```powershell
& $php artisan config:clear
& $php artisan migrate --no-interaction
& $php artisan migrate:status
```

If all migrations already ran, **Nothing to migrate** is success. No reseeding, fresh/reset migration, key regeneration or database switch is needed. Preserve **My First Health Tip** and all 12+ existing articles.

### B4 — Build frontend assets

```powershell
& $npm run build
Test-Path public/build/manifest.json
```

Expected: build succeeds and True. Installation success by itself is not build verification.

### B5 — Verify the application

Tests can rebuild tables: confirm phpunit.xml and any .env.testing still select only SQLite :memory:. Check inherited variables too; if the guard below throws STOP, do not continue or bypass it. Clear configuration immediately before testing, including when repeating B5 by itself. Then:

```powershell
& $php $composer validate --no-check-publish
& $php $composer check-platform-reqs
Get-ChildItem Env:APP_ENV,Env:DB_CONNECTION,Env:DB_DATABASE,Env:DB_URL -ErrorAction SilentlyContinue | ForEach-Object { throw ('STOP: inherited ' + $_.Name + ' may override test isolation. Use a clean terminal or ask for help; do not run tests yet.') }
```

**Checkpoint: only if no STOP/error appears**, continue with:

```powershell
& $php artisan config:clear
& $php artisan test --compact
& $php artisan route:list
```

See **VERIFICATION.md** for actual commands, outcomes and warnings from the latest run. Do not claim MySQL works based on successful SQLite tests. No global Composer/npm upgrades, public deployment or GitHub push are part of this task.

### B6 — Open the finished local site

This is the exact working command and does not depend on the variables above:

```powershell
Set-Location C:/laragon/www/healthpulse
.\.tools\php\php.exe -S 127.0.0.1:8080 -t public
```

After B1, `& $php -S 127.0.0.1:8080 -t public` is equivalent.

Keep the terminal open. Homepage: http://127.0.0.1:8080 ; admin: http://127.0.0.1:8080/admin . Local demo: admin@healthpulse.com / password123. Change known demo credentials before public use. Use Ctrl+C to stop. The temporary verification server is not a persistent hosted site.

The provided start.ps1 is an optional helper if your normal PowerShell policy permits it; no policy weakening is required for the direct command above. On a new terminal, repeat B1 before using these variables. Part A's troubleshooting applies: after B1 replace bare php with & $php (including php -S commands), substituting & $php artisan for php artisan, & $php $composer for composer, and & $npm for npm.cmd.

### Reference — packages already used (do not re-scaffold)

| Package | Purpose | Verification |
| --- | --- | --- |
| laravel/framework | Application framework, routing, validation, database and security services | `composer show laravel/framework` |
| laravel/breeze | Login, registration and account authentication scaffolding | `composer show laravel/breeze` |
| spatie/laravel-permission | Admin, Editor and User roles and permission checks | `composer show spatie/laravel-permission` |
| spatie/laravel-sluggable | Automatic article URL slugs | `composer show spatie/laravel-sluggable` |
| intervention/image | Resize uploaded cover images using GD | `composer show intervention/image` |
| laravel/sanctum | Protected API authentication | `composer show laravel/sanctum` |
| laravel/tinker | Development console | `composer show laravel/tinker` |
| phpunit/phpunit, mockery/mockery, fakerphp/faker | Automated testing, mocks and test data | `composer show --direct` |
| laravel/pint | PHP code formatting | `composer show laravel/pint` |
| nunomaduro/collision | Development error/test output | `composer show nunomaduro/collision` |
| laravel/pail, laravel/sail | Scaffold development utilities; not required for the Windows serve workflow | `composer show --direct` |
| tailwindcss, @tailwindcss/forms, postcss, autoprefixer | Tailwind 3 responsive styles, form styling and CSS processing | `npm ls --depth=0` |
| alpinejs | Interactive navigation and frontend controls | `npm ls --depth=0` |
| @tailwindcss/vite | Retained scaffold dependency; the verified build uses Tailwind 3/PostCSS | `npm ls --depth=0` |
| vite, laravel-vite-plugin | Build browser CSS/JavaScript assets | `npm ls --depth=0` |
| axios, concurrently | Browser HTTP utility and development process tooling | `npm ls --depth=0` |

The installed manifests and lockfiles are authoritative if scaffolding adds further frontend dependencies.

### Reference — deployment (not part of the local build)

1. Choose hosting compatible with locked PHP/extensions and a proper web server. This guide does not authorize purchasing hosting. Test a staging environment first.
2. Back up the database, uploads and private environment/key material. Preserve them across releases.
3. Set webroot to `public`; enable HTTPS. Never expose `.env`, vendor internals or the project root.
4. Provision a restricted database user and production credentials. Set `APP_ENV=production`, `APP_DEBUG=false` and HTTPS `APP_URL`. Preserve the production APP_KEY on updates; generate it only for a genuinely new installation.
5. Remove/secure all known demo accounts before public access. Do not run local demo seeds. Configure and test real mail transport for resets.
6. Build the release from its lockfiles:

```powershell
composer install --no-dev --prefer-dist --optimize-autoloader
composer check-platform-reqs --no-dev
npm.cmd ci
npm.cmd run build
```

7. Give only the web-process identity the needed write permissions to `storage` and `bootstrap/cache`; preserve persistent uploaded media. Create a public storage link only for intentionally public files; article covers stay private.
8. After backup and migration review, run:

```powershell
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

9. Verify public pages, login, permissions, uploads/forms and logs. Use a production web server, never PHP’s built-in `-S` server or `artisan serve`. Configure queue workers or scheduling only when actual application jobs require them.
10. Keep framework, PHP, Node and package security updates current through tested releases. Code rollback alone does not reverse database migrations. Check the official Laravel support schedule before deployment.

### Official references and scope

Installation guidance was checked against the official Git, Laragon, Composer, Node.js and VS Code pages linked in Part A. Local file paths and feature descriptions refer to this delivered project, not a generic Laravel scaffold.

- Laravel deployment: https://laravel.com/docs/12.x/deployment
- Laravel databases: https://laravel.com/docs/12.x/database
- Composer commands: https://getcomposer.org/doc/03-cli.md
- Laragon Quick add: https://laragon.org/docs/quick-add
- Node release schedule: https://github.com/nodejs/Release
- Laragon PATH integration: https://laragon.org/docs/isolated
- PHP built-in development server: https://www.php.net/manual/en/features.commandline.webserver.php
- PHP Windows: https://windows.php.net
- PHP configuration: https://www.php.net/manual/en/configuration.file.php
- PHP Windows extensions: https://www.php.net/manual/en/install.pecl.windows.php

**Limits:** SQLite is the verified application database; MySQL and the custom Apache domain require their own successful checks. Contact/newsletter data storage is not email delivery. Fresh-computer instructions are not proof of a clean Windows installation test. Keep the private environment, database, logs and backups off public repositories.
