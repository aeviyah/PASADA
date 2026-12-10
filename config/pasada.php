<?php

return [
    // Demo accounts stop working when this is false.
    'demo' => (bool) env('APP_DEMO', false),
    'admin_2fa' => (bool) env('PASADA_2FA_REQUIRED', true),
    'email_verification' => (bool) env('PASADA_EMAIL_VERIFICATION', false),
    'idle_timeout_minutes' => (int) env('PASADA_IDLE_TIMEOUT_MINUTES', 30),

    // Welcome page text. EDIT these to your cooperative's real name and details.
    'welcome' => [
        'org' => env('PASADA_ORG_NAME', 'PASADA Skit Cooperative'),
        'tagline' => 'Sakay na. Ride, track and book your skit.',
        'cards' => [
            ['icon' => '🏛️', 'title' => 'Our cooperative', 'text' => 'A community-run skit service that keeps schedules, fares and rides open and easy to follow.'],
            ['icon' => '🎯', 'title' => 'What it is for', 'text' => 'Safe, scheduled and trackable skit rides, with online booking, QR tickets and fair driver pay.'],
            ['icon' => '👨‍👩‍👧', 'title' => 'Beneficiaries', 'text' => 'Commuters, students, workers and families who ride the North and South lines every day.'],
            ['icon' => '📝', 'title' => 'Respondents', 'text' => 'Passengers, drivers and station staff whose feedback shaped this system.'],
        ],
    ],
];
