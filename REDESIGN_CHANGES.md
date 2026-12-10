# PASADA redesign pass: what changed, what is verified, what is NOT done

## Real bugs fixed (root causes)
1. **Driver/Passenger panels 500 after login**: duplicate Pages (`MyTrips`, `Earnings`, `Incidents`, `MyBookings`) share a slug with Resources, so their routes never exist, yet navigation/links called `Page::getUrl()` -> `Route [filament.driver.pages.trips] not defined`. Pages are now hidden from navigation and links point to the Resources.
2. **Driver dashboard 500**: `<x-pasada.route-map>` emitted an `@once` script/link block that broke Livewire's single-root rule. Scripts moved to `public/js/pasada-routemap.js`; Leaflet is now self-hosted in `public/vendor/leaflet` (no CDN).
3. **`/driver/trips`, `/driver/earnings`, `/passenger/bookings` 500**: `modifyQueryUsing(fn ($q) => ...)` — Filament injects `$query`, not `$q`.
4. **Language switch only affected some pages**: `SetLocale` was missing from the `web` middleware group.
5. Earlier pass: `config/view.php` compiled-path (`Please provide a valid cache path`) behind the original `/driver/login` 500 (verified `/driver/login` now renders and wrong credentials give a validation error).
6. Tests drifted from the schema (Spatie roles, `driver_profiles.code`, appearance keys). Fixed fixtures; 4 obsolete PHPUnit files that target a non-existent older schema are parked in `tests/_stale_legacy/*.txt` (same behaviours are covered by the Pest tests).

## New features
- `public/css/pasada-blue.css`: muted-blue design system (tokens for light/dark), loaded on public pages, login, panels, errors. Filament palette is blue/slate/steel.
- **Station Hall** (`/station`, also on home): PASADA Live Trolley Display carousel. Seat numbers come from `StationHallService` (capacity minus non-cancelled booking quantity). Auto/manual slides, trolley animation, synthesized sound (default OFF, toggle saved), reduced-motion respected, 30 s refresh.
- **Fleet** (`/fleet`): selecting a skit loads details + route map from `/fleet/{code}/map`. Leaflet map when station coordinates exist, otherwise a station diagram. Always labelled **Route Preview** (no GPS feed exists; vehicle marker = last driver checkpoint; ETAs are scheduled times).
- Privacy: boarding/drop-off counts only for staff, the assigned driver, and a passenger's own booking. No names are ever sent.
- Login: role cards with the local chibi SVGs, wider panel, full-width buttons. Theme + language toggles on login, public nav, panel top bar.
- Error pages 401/403/404/419/422/429/500/503, themed, EN/FIL, no internals.
- `php artisan pasada:demo-coordinates` (opt-in, fills only NULL station coordinates).

## Verified (automated, sandbox with throwaway SQLite)
`php artisan test`: 34 passed. Covers role page loads (admin/driver/passenger), driver login validation, availability numbers vs bookings, map privacy, language persistence, error pages.

## NOT done / not verified (be honest)
- No real browser test: animations, sound, Leaflet rendering, layout at 375px and visual polish of every page are **unverified**.
- Not run on MySQL/XAMPP.
- FIL translation covers public portal, Station Hall, Fleet, login cards, error pages, status labels in the display. Labels inside Filament resources/pages (hundreds) are still English.
- Dark/light: toggle + persistence implemented; every Filament widget was not visually audited.
- Real GPS: not available; needs a device/API feeding lat/lng (architecture ready: `StationHallService::map`).
- Reports/exports, payments, 2FA and other modules were not re-audited beyond the automated tests.
- Leaflet tiles need internet (OpenStreetMap); offline shows the diagram only if coordinates are missing.
- Your real DB was never touched; no migrations were added or run on it.
