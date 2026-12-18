# HealthPulse — Windows setup from a fresh clone

This guide describes the tested local setup on Windows. Run every command in **PowerShell** unless stated otherwise. Open PowerShell from Start; ordinary permissions are enough. Wait for each command to finish before running the next.

## Requirements

- Git for Windows
- Laragon with PHP **8.4.28** installed
- Composer
- Node.js **22 LTS** and npm; tested on **v22.24.0**. Node 18 may let npm run, but produces a version warning and is not the tested runtime.
- Internet access for the initial dependency installs

Use `npm.cmd` in PowerShell so the commands work without changing PowerShell's script execution policy.

## 1. Clone the project

Choose the parent folder where you want the project. These commands use Laragon's usual `C:\laragon\www` folder:

```powershell
Set-Location C:\laragon\www
git clone https://github.com/tonyworld-coder/healthpulse.git
Set-Location .\healthpulse
Test-Path .\artisan
```

The last command should print `True`. If Git says the destination already exists, use that existing folder and run `git status` before changing anything; do not clone over it.

## 2. Select and verify PHP 8.4.28

This project needs PHP 8.4.28. Keep only one PHP version in Laragon to avoid version selection and PATH conflicts. The recommended fix is to remove old PHP folders from `C:\laragon\bin\php\` (for example, `php-8.1.10` and `php-8.2.29`) and keep `php-8.4.28`. Afterward, restart Laragon, open a new PowerShell window, and check:

```powershell
where.exe php
php -v
```

`php -v` should now show **PHP 8.4.28** directly. If it does not, add the PHP 8.4.28 folder to this PowerShell session's PATH:

```powershell
$env:Path = 'C:\laragon\bin\php\php-8.4.28-Win32-vs17-x64;' + $env:Path
where.exe php
php -v
```

Once `php -v` shows 8.4.28, continue from the project root (the folder containing `artisan`) using plain `php artisan ...` and `composer ...` commands. The PATH change above only affects this PowerShell session. Also confirm Composer, Node, and npm:

```powershell
composer --version
node --version
npm.cmd --version
```

Node should report v22.24.0. Composer and npm should print version numbers.

## 3. Install PHP dependencies

```powershell
composer install
```

Wait for Composer to finish. It should create `vendor`. Keep `composer.lock`; do not use `composer update` as a setup fix.

## 4. Create local environment settings and application key

Use the SQLite example so a separate MySQL server is not needed for this local setup:

```powershell
Copy-Item .env.sqlite.example .env
php artisan key:generate
```

Keep `.env` private and local. Do not commit it or share its contents. If `.env` already exists, do not overwrite it; preserve its key and database settings.

## 5. Create and seed the local database

```powershell
php artisan migrate --seed
```

This creates the SQLite database, applies migrations, and inserts local demo content, including a demo admin account. On this fresh install the seed is expected; do not run it against an existing database just to repeat setup.

## 6. Install and build frontend assets

```powershell
npm.cmd install
npm.cmd run build
Test-Path .\public\build\manifest.json
```

The last command should print `True`. Keep `package-lock.json` and use `npm install` as tested.

## 7. Start the local site

```powershell
php artisan serve
```

Keep this PowerShell window open and visit the URL printed by Artisan, normally http://127.0.0.1:8000. Stop the server with **Ctrl+C**. The built-in server is for local development only.

For the delivered demo seed, the local admin is `admin@healthpulse.com` with password `password123`. Change or remove demo credentials before any public deployment.

## Common errors and fixes

| Error | Fix |
| --- | --- |
| `Could not open input file: artisan` | PowerShell is in the wrong directory. Run `Set-Location C:\laragon\www\healthpulse` (or your clone path) and confirm `Test-Path .\artisan` is `True`. |
| `php -v` shows an old version or the wrong PHP | Keep only PHP 8.4.28 in `C:\laragon\bin\php\` by removing old version folders such as `php-8.1.10` and `php-8.2.29`. Restart Laragon, open a new PowerShell, then check `where.exe php` and `php -v`. If needed, add `C:\laragon\bin\php\php-8.4.28-Win32-vs17-x64` to this session's PATH as shown in Step 2. |
| Composer reports a missing PHP extension or platform requirement | Check `where.exe php` and `php -v`; ensure Composer uses PHP 8.4.28 with the required extension. Do not use `--ignore-platform-reqs`. |
| `composer` is not recognized | Install Composer from its official Windows installer, reopen PowerShell, then check `composer --version`. |
| Node version warning, including with Node 18 | Install/use Node 22 LTS (tested v22.24.0), reopen PowerShell, and confirm `node --version`. |
| `npm.ps1 cannot be loaded` | Run `npm.cmd install` and `npm.cmd run build`; do not weaken PowerShell execution policy. |
| `Vite manifest not found` or pages have no styling | From the project root, run `npm.cmd install`, then `npm.cmd run build`; verify `Test-Path .\public\build\manifest.json` is `True`. |
| `No application encryption key has been specified` | On a new local setup only, run `php artisan key:generate`. Do not replace a key for an existing installation. |
| Database connection refused / `could not find driver` | Confirm `.env` was copied from `.env.sqlite.example` and `DB_CONNECTION=sqlite`; check PHP 8.4.28 has PDO SQLite enabled. Clear cached config with `php artisan config:clear`, then retry the migration. |
| `Address already in use` when starting the server | Another process is using the selected port. Stop the other local HealthPulse server with Ctrl+C, or run `php artisan serve --port=8081` and open the URL Artisan prints. |
| A command fails partway through | Read the first error, fix that cause, and rerun that step. Do not delete lockfiles, reset the database, or rerun seeding on an existing installation as a general fix. |

## Official downloads

- Git: https://git-scm.com/install/windows
- PHP for Windows: https://windows.php.net/download/
- Composer: https://getcomposer.org/download/
- Node.js: https://nodejs.org/en/download/
