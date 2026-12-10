# Demo accounts (seeded, DEMO DATA ONLY)

Shared password: `PasadaDemo#2026`

| Role | Email | Panel |
|---|---|---|
| Admin | admin@pasada.test | /admin (2FA setup on first sign-in) |
| Auditor (view and print only) | auditor@pasada.test | /admin |
| Drivers | driver1@pasada.test to driver5@pasada.test | /driver |
| Passengers | passenger1@pasada.test to passenger30@pasada.test | /passenger |

Sign in with the email address. These accounts stop working when `APP_DEMO=false`.
Create a real admin with `php artisan make:admin`.
