<?php

return [
    // auto = try the online model, fall back to the Local Assistant
    'provider' => env('AI_PROVIDER', 'local'),
    'throttle_per_minute' => 20,
    'timeout' => 8,
    'keys' => [
        'anthropic' => env('ANTHROPIC_API_KEY'),
        'gemini' => env('GEMINI_API_KEY'),
        'openai' => env('OPENAI_API_KEY'),
    ],
    'models' => [
        'anthropic' => 'claude-sonnet-4-5',
        'gemini' => 'gemini-1.5-flash',
        'openai' => 'gpt-4o-mini',
    ],
];
