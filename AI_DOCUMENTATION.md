# PASADA Assistant and AI Documentation

## What it does

PASADA provides a bilingual English / Filipino / Taglish assistant inside the Admin, Driver and Passenger Filament panels. It answers public questions about booking steps, fares, schedules, QR tickets, cancellation guidance and published advisories. It can also answer a user's own booking or earnings question only from that signed-in user's scoped records. Unknown questions receive an honest referral to the station office.

## Engines

1. **Local Assistant (default):** rule/intent matching and admin-managed FAQ entries stored in MySQL. It runs on the same XAMPP server and does not require an internet connection or API key.
2. **Optional online language model:** set `AI_PROVIDER=auto`, `openai`, `gemini` or `anthropic` and place the provider key in `.env`. `auto` tries configured providers. If a provider is missing, slow or fails, PASADA falls back to Local Assistant. The online provider is used only for unknown/general questions; live fares, schedules, advisories and account-specific answers stay local and database-grounded.
3. **Browser FAQ fallback:** each role has a bundled JSON FAQ (`faq-admin.json`, `faq-driver.json`, `faq-passenger.json`). The public-site service worker caches these static role FAQs and the assistant can search them if the server is unreachable while the page remains open.

## Request flow

```text
Signed-in panel widget
   | POST /chatbot/message (CSRF + 20 requests/user/minute)
   v
ChatbotService
   |-- known intent / role FAQ --> local SQL or FAQ answer
   |-- unknown + optional provider --> OnlineAssistant --> provider
   |-- provider unavailable --> Local Assistant fallback
   v
Response + engine label --> widget
   |
   +--> ai_logs (user, intent, sanitized prompt, response, engine, timestamp)
   +--> POST /chatbot/support-ticket --> support_tickets --> Admin Support Tickets resource

If the server is unreachable while the panel page is still open:
   browser widget --> cached role FAQ JSON --> offline answer
```

## Privacy rules

- Admin-only topics such as collections and payouts are not answered for passengers, drivers or auditors.
- Account-specific booking and earnings answers use only the authenticated user's profile relation.
- External language-model requests are restricted to unknown/general questions. The application does not send account records, booking lists, earnings, payment rows, names, QR tokens or admin reports to the provider.
- Common email addresses, phone numbers and PASADA references are removed from online prompts and AI log prompts. Private account-answer text is omitted from AI logs.
- Public tracking and verification pages show status, route and date only; they do not show passenger names, amounts or QR tokens.
- Unknown questions do not produce invented fares or schedules; the assistant refers the user to the station office.

## How to configure

- Leave `AI_PROVIDER=local` for an offline-only deployment.
- For an online provider, set one of `OPENAI_API_KEY`, `GEMINI_API_KEY` or `ANTHROPIC_API_KEY` in `.env` and choose that provider or `auto`.
- Never commit `.env` or API keys.
- To edit canned answers, use the Admin Chatbot FAQ resource.
- To hand a question to the station team, use **Talk to admin**. It creates a support ticket visible in the Admin Support Tickets resource.

## Five-minute demonstration

1. Sign in as a passenger and ask how to book a trip or use a QR ticket.
2. Ask for a fare or upcoming trip; the local engine reads current PASADA data.
3. Sign in as a driver and ask how to post a checkpoint or use offline operations.
4. Ask a passenger/driver account about admin collections; the assistant refuses the admin-only topic.
5. Disable the network while the panel page is open and ask a question covered by the role FAQ; the browser fallback should answer from its cached JSON.
6. Use Talk to admin and show the generated support ticket in the Admin panel.
7. If an online provider is configured, ask an unknown general question and observe the AI Online badge; remove connectivity or the key and observe local fallback.

## Likely defense questions

**Does the assistant need an API key?** No. Local Assistant is the default and runs without internet or an API key.

**Does the online model see private records?** No. The optional model is only used for unknown/general questions and receives no user account records or database result context.

**What happens when internet is unavailable?** The local engine works while the PASADA server is available. If the server itself is unreachable, the open page can use the cached role-specific browser FAQ.

**Can a passenger see another passenger's booking?** No. Booking answers are scoped through the signed-in passenger profile, and admin-only topics are role-restricted.

**What happens when the assistant is unsure?** It says it is unsure and directs the user to the station office rather than inventing a fare or schedule.

## Acknowledgement

PASADA was developed with assistance from AI coding tools. External libraries include Laravel, Filament, Livewire, DomPDF, PHPWord, OpenSpout, Simple QR Code, Google2FA and other Composer/NPM dependencies listed in the project manifests. Their respective licenses and versions must be reviewed before deployment.
