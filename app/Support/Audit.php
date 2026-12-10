<?php

namespace App\Support;

use App\Models\ActivityLog;

class Audit
{
    public static function log(string $action, ?string $entity = null, ?string $details = null): void
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'entity' => $entity,
            'details' => $details ? mb_substr($details, 0, 250) : null,
            'ip' => static::maskIp(request()?->ip()),
        ]);
    }

    public static function maskIp(?string $ip): ?string
    {
        if (! $ip) {
            return null;
        }

        return str_contains($ip, '.')
            ? preg_replace('/\.\d+$/', '.xxx', $ip)
            : preg_replace('/:[^:]*$/', ':xxxx', $ip);
    }
}
