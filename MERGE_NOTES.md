# PASADA Combined Project — Merge Notes

## Source archives
- Base project: PASADA.zip
- Update overlay: PASADA-source-v2.zip

## Merge method
The full Laravel project from PASADA.zip was retained.
The files in PASADA-source-v2.zip were mapped from its `PASADA/overlay/` folder
into the matching locations under the Laravel project's `pasada/` directory.
The five project documentation/setup files at the overlay root were also placed
under `pasada/`.

## Merge totals
- Files in base archive: 310
- Files supplied by update archive: 222
- Existing project files replaced by update: 116
- New files added: 106
- Total files in combined project: 416

## Important verification status
This is a source-level merge only. It does NOT mean the Laravel application has
been installed, executed, migrated, or tested. The source documentation states
that PHP/Composer execution was not available when the project was generated.
Before treating the system as working, install dependencies, configure `.env`,
run migrations and seeders, run `php artisan test`, and manually test each
role's CRUD, booking, payment, QR, offline sync, notification, and export flows.

## Review note
The update overlay intentionally replaces files at matching project paths.
If a conflict is discovered during runtime testing, compare the corresponding
file with the original PASADA.zip version before changing it.
