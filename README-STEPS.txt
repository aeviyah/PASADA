PASADA - XAMPP / LOCAL SETUP

REQUIREMENTS
- PHP 8.2+ (8.2, 8.3 or 8.4)
- Composer 2.x
- Node.js LTS and npm
- MySQL or MariaDB (XAMPP)
- PHP extensions: pdo_mysql, mbstring, zip, gd, intl, openssl, tokenizer, xml, ctype, fileinfo, json, bcmath

INSTALL
1. Copy the pasada folder into C:\xampp\htdocs\pasada
2. Start Apache and MySQL in XAMPP.
3. Create an empty database named pasada in phpMyAdmin.
4. Copy .env.example to .env and set DB_DATABASE=pasada, DB_USERNAME=root, DB_PASSWORD=.
5. Open a terminal in C:\xampp\htdocs\pasada.
6. composer install
7. php artisan key:generate
8. php artisan optimize:clear
9. php artisan migrate
10. php artisan db:seed
11. npm install
12. npm run build
13. php artisan storage:link
14. php artisan serve
15. Open http://127.0.0.1:8000

DEMO DATA
See LOGIN_ACCOUNTS.md. Demo accounts are for local demonstration only. Set APP_DEMO=false and remove/disable demo users before any production deployment. Never deploy with APP_DEBUG=true or the sample passwords.

OPTIONAL ONLINE AI
Set AI_PROVIDER=local (default), auto, openai, gemini or anthropic. Add the selected API key to .env only. The Local Assistant works without internet. The online assistant is limited to general public-information questions and must fall back to Local Assistant when unavailable. Do not put keys in source control.

DRIVER OFFLINE MODE
The driver offline page queues boarding, alighting and checkpoint actions in the current browser tab and retries when online. It uses server-side revalidation and idempotency keys. Keep the tab open while offline actions are pending. Payments and payouts are online-only. Private rider manifest pages are deliberately not cached by the service worker.

RESET WARNING
php artisan migrate:fresh --seed
WARNING: THIS ERASES ALL DATABASE TABLES AND DATA. Use only on a disposable development database.

PRODUCTION NOTE
This project is pinned to Laravel 10.50.3 and Filament 3.3.0 for the school-project specification. Laravel 10 is outside its security-support window. Before production deployment, migrate to a currently supported Laravel release, review all dependencies, configure HTTPS, backups, mail, queue workers, secure cookies, APP_DEBUG=false and APP_DEMO=false, and perform a full security and privacy review.

VERIFICATION STATUS
This handoff package contains implementation work based on the PASADA Master Development Prompt. Runtime verification, database migration execution, browser/device acceptance, third-party API credentials, export output inspection and full Pest suite execution are still required. Do not treat unexecuted checks as passed.
