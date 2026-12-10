# PASADA implementation status — 6 December 2026

This document records source-level work in this package. A source file is not proof of a working feature. Anything marked **not runtime-verified** still needs a full local XAMPP run.

## Work added in this completion pass

- Added `notification_preferences` with per-user event keys and unique user/event constraint; aligned the preference manager and notification sender to the same `event_key` column.
- Added `trolley_photos`, `account_data_requests`, and `route_change_logs` support tables, plus corresponding basic Eloquent models for trolley photos and account data requests.
- Added an `ai_logs.response` field so both local and online chatbot answers can be logged.
- Added role helper methods (`hasRole`, `hasAnyRole`) to `User`, matching the enum-based role implementation used by the project.
- Added explicit booking and driver-earning policies and registered them in `AuthServiceProvider`.
- Added Form Request classes for booking, trip, incident, and chatbot message validation.
- Fixed LocalAssistant references to the actual schema (`departs_at`, `is_published`, profile IDs, booking reference).
- Added optional OpenAI, Gemini and Anthropic adapters with local fallback. Online questions are sanitized for common contact/reference patterns; the online engine is not sent private booking, earnings or collections query results.
- Added support-ticket handoff from the chatbot to the admin support-ticket resource.
- Added print report types for trip boarding and alighting.
- Changed driver offline queue storage to tab-session storage and stopped the service worker from caching the authenticated rider manifest page.
- Added shared monochrome glass UI tokens, accessible focus states and reduced-motion behavior.
- Added an ownership policy test file and updated the XAMPP setup instructions.

## Still needs implementation or a full audit against the PDF

- Full Form Request adoption across every mutation; the new request classes are not automatically wired into every Filament form/action.
- Full policy coverage for every model/resource, including every nested relation and every custom Livewire action. Existing query scoping must be audited page by page.
- Complete relation-manager coverage for Driver-to-Trips and all master-data relationships.
- Complete dashboard widget set: passenger chart, trip performance, driver comparison, skit utilization, pending approvals, and live active-trip panel with date filters and verified SQL aggregates.
- Full email queue setup, mail templates, event-by-event notification dispatch, unread dropdown filters, toast updates and all deep links.
- Full chatbot browser fallback with per-role `faq.json`, Fuse.js, queued questions and connectivity health ping. Current local server assistant and optional online adapter are separate from a complete browser-only offline chatbot.
- Full service-worker/app-shell PWA experience across the driver portal. The private manifest is intentionally not cached; offline operation still requires the driver offline page to be loaded before disconnecting.
- Appearance photo upload review, four-photo enforcement, secure private photo delivery, complete approval comparison/revert workflow verification, and all visual customization fields.
- Complete signature animation set (3D skit gallery, GSAP turntable, Trip Rail tags, full Station Hall 3D walls, Rail Depot Control Room, motion pause control and all micro-interactions).
- Export dropdown integration and filter-aware exports on every exportable List and View page; output inspection for PDF, DOCX and XLSX; complete print preview toolbar and all specified print types.
- Full account retention/anonymization workflow and secure account access/correction request administration.
- Security review for CSP, rate limiting by email+IP, QR rate limits, upload re-encoding, secure file storage, session idle timeout, and production settings.
- Full seed-data audit to confirm exact counts and realistic three-week demo activity.
- Every automated and manual acceptance test in PDF Section 18; no claim is made that the complete test suite passes.

## Not runtime-verified

- Laravel application boot, Composer dependency resolution, migrations on MySQL/MariaDB, seeders, all Filament panel routes, Livewire actions, database transactions under concurrency, mail queue, online AI credentials, browser PWA behavior, PDF/DOCX/XLSX output, and mobile 375px behavior.
- Run `composer install`, `php artisan optimize:clear`, `php artisan migrate:fresh --seed` (destructive), `php artisan test`, `npm install`, and `npm run build` in a disposable local database/environment before relying on this project.

## Additional integration fixes in this pass

- Enabled resource discovery in Driver and Passenger panels so their Filament Resources actually register alongside custom Pages.
- Corrected schema mismatches in driver trip/booking/earning screens, attendance, skit gallery, depot widget and operational KPI queries (profile IDs, `reference`, `departs_at`, `total`, actual payment schema).
- Corrected QR scanning to call the real boarding/alighting service signatures and require a route station; split Arrive and Complete into valid status transitions.
- Corrected the driver incident form/query to use `driver_id`, `title`, `details`, and private evidence uploads; added authorized evidence delivery.
- Corrected the skit customizer to use the shared appearance service, assigned skit lookup, schema-backed appearance options, private photo uploads and admin photo approval.
- Added admin read-only resources for driver payouts and attendance, plus a privacy-request review resource and user request endpoint.
- Fixed support-ticket user relationship and routed all operational notifications through preference-aware delivery.
- Reworked the public service worker to cache only public pages and static assets; it no longer caches authenticated panel pages, private attachments, printouts or Livewire responses.
- Added per-role static browser FAQ files and online-to-browser fallback in the chat widget; registered the public/static-only service worker in Filament panels.
- Added tab-session clearing for pending driver actions on sign-out, and configured the panel idle-timeout middleware.
- Updated the AI documentation and password rules; `.env` is excluded from the deliverable package.
- Added admin resources for driver payout history and driver attendance; added a privacy request review queue.
- Added a user relation to support tickets and linked the chatbot handoff to that queue.
- Corrected the driver scan page to require the assigned trip and station and to call the real boarding/alighting service API.
- Added role-specific cached FAQ JSON for passenger, driver, auditor and admin; the chat widget now falls back to that FAQ while an already-open panel page is offline.
- Public service-worker cache is now limited to public pages and static assets; it excludes authenticated pages, private uploads, print routes and Livewire.

**Important:** this remains a source-level implementation pass. The PDF's full premium 3D/GSAP motion system, all dashboard widgets, full filter-aware export integration, exhaustive policy/form-request coverage, and full acceptance test suite are not yet complete. The application has not been booted because this environment has no Composer executable, no `vendor/` directory and no `composer.lock`.
