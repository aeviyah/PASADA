# PASADA – BOOK. RIDE. TRACK.
Rail skit (trolley) booking, driver and tracking system. Laravel 10.50.3 · Filament 3.3.0 · Livewire 3.8.11 · PHP 8.2+.
See **README-STEPS.txt** for XAMPP setup, **LOGIN_ACCOUNTS.md** for demo accounts, **DELIVERABLES.md** for what is/isn't built.
Security note: Laravel 10 is past its security-support window; fine for a local school project, move to a supported version for production.
Set `APP_DEBUG=false` and `APP_DEMO=false` in production. Chatbot/AI config: `config/ai.php` + `.env`.

## Dashboard mascot and route maps

The floating animated PASADA trolley mascot appears in all authenticated panels. Select it (or the **Ask PASADA** label) to open the role-aware chatbot. The Admin, Driver and Passenger dashboards also include a Leaflet/OpenStreetMap route map. Map locations come from station coordinates; they are intentionally not guessed or fabricated.

To plot your real routes, open **Admin → Stations → Edit**, then enter each station's GPS **Latitude** and **Longitude**. Save the station and refresh the dashboards. The map draws the route from the ordered station list and marks the latest driver-reported checkpoint. This is checkpoint-based tracking, not continuous GPS. Map tiles require an internet connection; chatbot local mode remains separate from map tile availability.
