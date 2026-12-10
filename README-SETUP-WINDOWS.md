# PASADA — merged Laravel project + Red/Black UI/UX

This package combines:
- `pasadaZ.zip`: the full PASADA Laravel application and its existing modules.
- `PASADA-RedBlack-EBarangay-UIUX-Integrated(1).zip`: the PASADA red/black UI layer and interaction assets.

The PASADA application is the source of truth for routes, models, migrations, business rules and portals. The overlay files were copied into their matching locations. Pre-integration versions of overwritten files are retained in `_pre_integration_backup/` for comparison.

## Requirements
- Windows 10/11
- PHP 8.2+ with required extensions (XAMPP PHP 8.2+ recommended)
- Composer 2
- Node.js LTS + npm
- MySQL/MariaDB (XAMPP)
- VS Code

## Setup (Windows / XAMPP)

1. Extract this ZIP. The project folder is `pasada`.
2. Move the `pasada` folder to `C:\\xampp\\htdocs\\pasada` (or another workspace).
3. Start Apache and MySQL in XAMPP.
4. Open `http://localhost/phpmyadmin`, create a database named `pasada` using `utf8mb4_unicode_ci`.
5. Open `C:\\xampp\\htdocs\\pasada` in VS Code.
6. In the VS Code terminal (PowerShell), run:

```powershell
Copy-Item .env.example .env
composer install
php artisan key:generate
npm install
```

7. Edit `.env` and set:

```dotenv
APP_NAME=PASADA
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pasada
DB_USERNAME=root
DB_PASSWORD=
```

Use your actual MySQL password if you configured one.

8. Create the database tables:

```powershell
php artisan optimize:clear
php artisan migrate --seed
```

If the seeder command reports that there are no seeders, use `php artisan migrate` instead. Review `database/seeders` and the project documentation before creating admin accounts.

9. Build frontend assets:

```powershell
npm run build
```

10. Start Laravel:

```powershell
php artisan serve
```

Open `http://127.0.0.1:8000`.

## Useful commands

```powershell
php artisan route:list
php artisan migrate:status
php artisan optimize:clear
php artisan test
```

Stop the local server with `Ctrl+C`.

## Important notes
- `.env` is intentionally not included. Create it from `.env.example`; never share real credentials.
- `vendor/` is included in this consolidated package. If it is missing or incomplete, run `composer install`. `node_modules/` is not included; run `npm install` before `npm run build`.
- Do not run `migrate:fresh` on a database containing data; it deletes existing tables.
- Use only the documented admin-user creation flow in the project (see `AI_DOCUMENTATION.md` and `app/Console/Commands/MakeAdmin.php`).
- The package was statically checked: 492 PHP files passed `php -l`; Laravel `route:list` completed successfully in the build environment. A full browser/XAMPP/MySQL acceptance test has not been performed here.
- AI features that use external providers may require API keys in `.env`; the local provider is configured by default in `.env.example`.
