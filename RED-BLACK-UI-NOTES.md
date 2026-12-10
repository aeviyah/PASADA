# PASADA Red/Black + E-Barangay UI/UX Integration

## What this package is
This is a **UI/UX integration overlay**, not a replacement Laravel application. It keeps the PASADA Laravel/Filament architecture and PASADA-specific views, routes, data, services and role permissions. The E-Barangay ZIP is used only as a source of interaction/design patterns; its barangay branding, resident records, PHP modules, database, sample data and business workflows are not copied.

## Adapted design and interaction patterns
- E-Barangay background scene / layered movement -> PASADA animated rail landscape and moving trolley scene (`scene.blade.php`).
- E-Barangay theme persistence -> PASADA dark/light toggle using the existing `theme` localStorage key and `preferences.theme` endpoint exposed by the PASADA layout.
- E-Barangay FLIP image/card transitions -> PASADA pointer spotlight, gentle hero-card 3D tilt, staggered reveal and animated count-up.
- E-Barangay interactive navigation -> PASADA responsive navigation and keyboard-accessible Station Hall with drag/swipe and wall navigation.
- E-Barangay glass surfaces and modals -> PASADA red/black glass cards, signal-light glow, illuminated borders and motion accents.
- E-Barangay's green/gold palette is **not** used. PASADA uses black/charcoal with deep red, crimson and restrained white/silver highlights.

## PASADA functionality retained
The public home page continues to use PASADA Blade variables and routes for trips, routes, fleet, announcements, passenger/driver/admin sign-in, tracking and help. No E-Barangay residents, officials, documents, payments or sample statistics have been introduced.

## Files added or changed in this integration
- `public/css/pasada-rb.css` — appended PASADA-specific interaction and Station Hall styles.
- `public/js/pasada-fx.js` — consolidated theme, pause, role tabs, reveal, count-up and spotlight/tilt behavior.
- `public/js/pasada-hall.js` — new Station Hall controller (keyboard, swipe/drag, mobile/reduced-motion fallback).
- `resources/views/public/home.blade.php` — adds the spotlight/tilt behavior to the portal glass card.
- `RED-BLACK-UI-NOTES.md` — this integration note.

All other PASADA overlay files are retained from the supplied PASADA ZIP.

## Apply to the actual Laravel project
1. Back up the current PASADA project.
2. Extract this package and copy the contents of `pasada/` into the Laravel project root, preserving paths. Allow overwrite only for the listed changed files.
3. Confirm the existing project already contains the base `public/css/pasada-ui.css`, `public/js/pasada-site.js`, `public/js/pasada-app.js`, the referenced Blade components/services, route names, translations and the `preferences.theme` POST route. Those are referenced by the supplied overlay but are not included in the supplied PASADA ZIP.
4. Ensure the public layout loads `pasada-fx.js` (it already does) and the homepage loads `pasada-hall.js` (it already references it; this package now supplies it).
5. Run `php artisan optimize:clear`, then `php artisan view:clear`, `php artisan route:clear`, `php artisan config:clear`.
6. Test `/`, `/trips`, `/routes`, `/fleet`, `/track`, `/verify`, `/help`, `/admin/login`, `/driver/login`, `/passenger/login` at desktop and mobile widths.

## Important limitations / not claimed as completed
- The supplied PASADA ZIP contains only 32 overlay entries, not the full Laravel application. It references additional assets/classes/routes that are not present in that ZIP.
- The PDF's complete backend modules, resources, notifications, policies, widgets, database, and tests cannot be created or verified from this UI overlay alone.
- JavaScript syntax checks, PHP lint for the supplied PHP file, and ZIP integrity checks passed. Laravel execution and XAMPP integration tests were not run in this environment. This package has not been represented as a fully tested or fully functional PASADA application.
- The PDF originally specifies monochrome colors, while the user's later explicit instruction requests red/black. This overlay follows the user's red/black instruction while preserving PASADA's functional specification.
