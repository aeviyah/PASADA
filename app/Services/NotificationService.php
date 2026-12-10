<?php

namespace App\Services;

use App\Models\User;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;

/** In-app notifications (Filament database notifications) honoring per-user preferences. Users only ever see their own. */
class NotificationService
{
    public const EVENTS = [
        'booking_created' => 'Booking created', 'booking_confirmed' => 'Booking confirmed', 'booking_cancelled' => 'Booking cancelled',
        'payment_recorded' => 'Payment recorded', 'receipt_ready' => 'Receipt ready', 'schedule_change' => 'Schedule change or delay',
        'driver_reassigned' => 'Driver reassigned', 'skit_reassigned' => 'Skit reassigned', 'checkpoint_updated' => 'Checkpoint updated',
        'trip_completed' => 'Trip completed', 'payout_processed' => 'Payout processed', 'appearance_reviewed' => 'Skit appearance approved or rejected',
        'incident_status' => 'Incident status changed', 'security_alert' => 'Security alert',
    ];

    public static function send(?User $user, string $event, string $title, string $body = ''): void
    {
        if (! $user) {
            return;
        }
        try {
            $pref = DB::table('notification_preferences')->where(['user_id' => $user->id, 'event_key' => $event])->first();
            if ($pref && ! $pref->in_app) {
                return;
            }
            Notification::make()->title($title)->body($body)->icon('heroicon-o-bell')->sendToDatabase($user);
            if ($pref && $pref->email) {
                dispatch(fn () => \Illuminate\Support\Facades\Mail::raw($body ?: $title, fn ($m) => $m->to($user->email)->subject($title))); // runs on the queue worker
            }
        } catch (\Throwable $e) {
            report($e); // a notification failure must never break a booking or payment
        }
    }
}
