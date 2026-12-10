<?php

namespace App\Support;

use App\Models\User;
use App\Services\NotificationService;

/** Central notification facade: every event respects the user's in-app/email preferences. */
class Notify
{
    public static function user(?User $user, string $title, string $body): void
    {
        if (! $user) return;
        $normalized = strtolower($title);
        $event = match (true) {
            str_contains($normalized, 'booking created') => 'booking_created',
            str_contains($normalized, 'booking cancelled') => 'booking_cancelled',
            str_contains($normalized, 'payment received') => 'payment_recorded',
            str_contains($normalized, 'receipt') => 'receipt_ready',
            str_contains($normalized, 'schedule') || str_contains($normalized, 'delay') => 'schedule_change',
            str_contains($normalized, 'checkpoint') => 'checkpoint_updated',
            str_contains($normalized, 'trip completed') => 'trip_completed',
            str_contains($normalized, 'payout') => 'payout_processed',
            str_contains($normalized, 'skit look') => 'appearance_reviewed',
            str_contains($normalized, 'incident') => 'incident_status',
            str_contains($normalized, 'assigned') => 'driver_reassigned',
            default => 'security_alert',
        };
        NotificationService::send($user, $event, $title, $body);
    }

    public static function admins(string $title, string $body): void
    {
        User::query()->where('role', 'admin')->where('is_active', true)->get()
            ->each(fn (User $admin) => static::user($admin, $title, $body));
    }
}
