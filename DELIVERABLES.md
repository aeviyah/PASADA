# Deliverables and honest status

## Status of testing
* Checked: PHP syntax of every file, internal class references, TOTP against RFC 6238 vectors.
* Checked in a real browser with hand-made page copies and a fake server: offline queue and
  once-only send, Station Hall turning and phone fallback, skit rail selection and arrow keys.
* **Not run**: the application, migrations, seeder, screens, exports and the Pest tests.
  Laravel and Filament could not be installed where the code was written.

## Added in the second pass (also NOT run)
Backup download (Settings, admin only, logged); log out other devices (sidebar, needs password); refund flag on staff-cancelled paid bookings; Filipino toggle for the public site; theme preference saved per user; migration `000005`; `tests/Feature/ExtrasTest.php`. Only `php -l` was run on these.

## Built (source written)
Three Filament panels with role gates; admin 2FA; passenger registration; make:admin;
fleet, route, station, fare, trip, booking, payment, earning, incident, announcement,
skit-look and audit screens; booking with capacity locking and fare snapshot; one QR ticket
per rider; boarding, alighting, checkpoints; cash payments, receipts, payouts; driver
attendance; skit customizer with approval and revert; animated SVG skit; flip ticket card;
public pages including track and verify; PDF/Word/Excel exports; database notifications;
local chatbot with editable answers; settings, insights, draft writer, feedback, sign-in and
export history screens; driver offline page with once-only sync; skit rail gallery; Station
Hall on the home page; custom error pages; demo seeder; a small Pest suite.

## NOT built or only partly built (from the specification)
* Offline mode covers one separate page (/driver-offline) for boarding, alighting and
  checkpoints. The rest of the driver portal needs a connection. Installing it and reopening
  it offline needs localhost or HTTPS. Cached rider names stay on the phone after sign-out.
* Online AI model, browser offline FAQ, support tickets. Insights and the draft writer
  are rule-based templates, not a language model.
* Isometric Control Room (a simple depot widget instead), Trip Rail tags, ticket drag physics and style chips, GSAP/Three.js.
* Most of the premium UI pass: custom component library, domain icon set, self-hosted fonts,
  command palette beyond Filament search, bottom tab bar.
* Filipino language: only the public site header/footer and the new screens are translated (`lang/fil/pasada.php`); Filament panel labels are still English.
* Theme preference is saved to `users.theme_preference` from the public site toggle only; the Filament panel toggle still uses browser storage.
* Notification preferences, email notifications, passenger/driver custom bell filters.
* Skit photo uploads, headlight style options, incident attachments.
* Relation manager on the Station side, driver comparison and utilization charts, FullCalendar.
* Strict script CSP, account anonymization/retention.
* Refund tracking only flags the payment (`refund_due_at`); there is no screen yet to mark it refunded.
* Many tests listed in spec section 18; no true concurrency test.
* USER_MANUAL screenshots.

## Differences from the specification
* Roles use a column and checks in code instead of spatie/laravel-permission.
* TOTP is a small built-in class instead of a plugin.
* Plain CSS in public/css instead of Tailwind themes built with Vite.
* Login rate limiting is Filament's built-in limiter (not per email + IP).
* Capacity is counted for the whole trip, not per route segment.

## Architecture
```mermaid
flowchart LR
  B[Browser] --> P[Public Blade pages]
  B --> F[Filament panels: admin, driver, passenger]
  P --> S[Services]
  F --> S
  S --> M[Eloquent models] --> D[(MySQL)]
  S --> X[DocumentExporter: PDF, DOCX, XLSX]
```

## ER diagram
```mermaid
erDiagram
  users ||--o| driver_profiles : has
  users ||--o| passenger_profiles : has
  driver_profiles ||--o{ trips : drives
  trolleys ||--o{ trips : used_in
  trolleys ||--o{ trolley_appearances : versions
  trolleys ||--o{ maintenance_records : has
  routes ||--o{ route_stations : has
  stations ||--o{ route_stations : in
  routes ||--o| fare_rules : priced_by
  routes ||--o{ trips : has
  trips ||--o{ bookings : receives
  trips ||--o{ tracking_updates : reports
  passenger_profiles ||--o{ bookings : makes
  bookings ||--|{ booking_passengers : riders
  booking_passengers ||--|| qr_tickets : ticket
  booking_passengers ||--o| boarding_records : boards
  booking_passengers ||--o| alighting_records : alights
  bookings ||--o| payments : paid_by
  payments ||--|| receipts : issues
  trips ||--o| driver_earnings : earns
  driver_payouts ||--|{ driver_payout_items : contains
  driver_earnings ||--o| driver_payout_items : paid_in
```

## Completion pass update (2026-12-06)

A further source-level completion pass added notification preference schema alignment, missing support tables, user role helper methods, booking and earning policies, reusable Form Requests, chatbot online-provider adapters with local fallback, chatbot support-ticket handoff, boarding/alighting print reports, safer driver offline caching, and shared monochrome UI tokens. See `IMPLEMENTATION_STATUS.md` for the exact additions and the remaining work. These additions have not been verified by a full Laravel/MySQL runtime run; they must not be represented as passed acceptance tests.
