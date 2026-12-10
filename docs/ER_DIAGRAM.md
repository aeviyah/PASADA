# PASADA ER diagram (Mermaid – open in GitHub/VS Code preview or mermaid.live)

```mermaid
erDiagram
  users ||--o| driver_profiles : has
  users ||--o| passenger_profiles : has
  trolleys ||--o{ driver_profiles : assigned
  trolleys ||--o{ trolley_appearances : versions
  trolleys ||--o{ maintenance_records : has
  trolleys ||--o{ trips : runs
  routes ||--o{ route_stations : ordered
  stations ||--o{ route_stations : on
  routes ||--o{ fare_rules : prices
  routes ||--o{ trips : scheduled
  users ||--o{ trips : drives
  trips ||--o{ bookings : has
  users ||--o{ bookings : makes
  bookings ||--o{ booking_passengers : riders
  booking_passengers ||--|| qr_tickets : ticket
  booking_passengers ||--o| boarding_records : boards
  booking_passengers ||--o| alighting_records : alights
  trips ||--o{ tracking_updates : checkpoints
  trips ||--o{ trip_status_histories : history
  trips ||--o{ incidents : reported
  bookings ||--o{ payments : paid_by
  payments ||--|| receipts : receipt
  trips ||--o| driver_earnings : earns
  driver_earnings ||--o| driver_payout_items : paid_in
  driver_payouts ||--o{ driver_payout_items : contains
  users ||--o{ driver_attendances : clocks
  users ||--o{ chat_conversations : chats
  chat_conversations ||--o{ chat_messages : messages
  users ||--o{ support_tickets : raises
  users ||--o{ login_histories : logs
  users ||--o{ notification_preferences : prefers
  users ||--o{ activity_logs : audit
```
