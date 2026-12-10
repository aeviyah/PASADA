<?php

// Usage: php configure-env.php path/to/.env
$path = $argv[1] ?? exit("Missing .env path\n");
$env = file_get_contents($path) ?: exit("Cannot read {$path}\n");

foreach ([
    'APP_NAME' => 'PASADA', 'APP_URL' => 'http://127.0.0.1:8000', 'APP_DEMO' => 'true',
    'DB_CONNECTION' => 'mysql', 'DB_DATABASE' => 'pasada', 'MAIL_MAILER' => 'log',
    'SESSION_LIFETIME' => '60', 'PASADA_2FA_REQUIRED' => 'true', 'PASADA_EMAIL_VERIFICATION' => 'false',
] as $key => $value) {
    $line = "{$key}={$value}";
    $env = preg_match("/^{$key}=.*$/m", $env)
        ? preg_replace("/^{$key}=.*$/m", $line, $env)
        : rtrim($env)."\n{$line}\n";
}

file_put_contents($path, $env);
echo "Updated .env\n";
