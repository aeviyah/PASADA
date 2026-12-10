# PASADA architecture (one page)

```mermaid
flowchart LR
  B[Browser / PWA] -->|HTTPS| W[Public Blade site]
  B --> A[/admin Filament/] & D[/driver Filament PWA/] & P[/passenger Filament/]
  A & D & P --> S[Services: Booking, Capacity, Fare, Payment, Trip, Boarding, Earnings, Notification, Insights]
  W --> T[TrackingService - no personal data]
  S --> M[(MySQL)]
  B -->|POST /chatbot/message| C[ChatbotController] --> L[LocalAssistant] --> M
  C -.optional, public info only.-> O[Online model]
  C --> AL[(ai_logs)]
  D -->|offline queue + idempotency key| Y[/offline/sync/] --> S
  A & D & P --> X[DocumentExporter -> PDF / DOCX / XLSX]
```
Layers: Presentation (Blade, Livewire, Filament, Alpine) · Application (Services, Middleware, Notifications) · Data (Eloquent, MySQL).
Security: role-gated panels, mandatory admin TOTP (`/two-factor`), idle timeout, security headers, hashed QR tokens, login history, ownership-checked `/print`.
