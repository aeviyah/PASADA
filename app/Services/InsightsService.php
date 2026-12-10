<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingPassenger;
use App\Models\DriverEarning;
use App\Models\MaintenanceRecord;
use App\Models\Trip;

/** Rule-based analysis of aggregate numbers. No names leave this class. */
class InsightsService
{
    /** @return array<int,string> */
    public function summary(): array
    {
        $since = now()->subDays(30);
        $lines = [];

        $trips = Trip::with('route', 'trolley')
            ->withSum(['bookings as seats_taken' => fn ($q) => $q->where('status', '!=', 'cancelled')], 'quantity')
            ->where('status', 'completed')->where('departs_at', '>=', $since)->get();

        foreach ($trips->groupBy('route_id') as $group) {
            $seats = $group->sum(fn ($t) => $t->trolley->capacity);
            $used = $seats ? round($group->sum(fn ($t) => (int) $t->seats_taken) / $seats * 100) : 0;
            $note = $used < 40 ? ' Low use: consider fewer trips or a smaller skit.' : '';
            $lines[] = "{$group->first()->route->name}: {$used}% of seats filled in the last 30 days.{$note}";
        }

        $noShows = BookingPassenger::whereDoesntHave('boarding')
            ->whereHas('booking', fn ($q) => $q->where('status', 'completed')->where('created_at', '>=', $since))
            ->count();
        $lines[] = "Paid riders who did not board (30 days): {$noShows}.";
        $lines[] = 'Unpaid bookings: '.Booking::where('status', 'pending')->count().'.';
        $lines[] = 'Driver earnings waiting for payout: PHP '.number_format((float) DriverEarning::where('status', 'pending')->sum('amount'), 2).'.';
        $lines[] = 'Maintenance jobs not yet completed: '.MaintenanceRecord::whereNull('completed_on')->count().'.';
        $lines[] = 'Trips currently delayed: '.Trip::where('status', 'delayed')->count().'.';

        return $lines;
    }

    public function draft(string $type, string $topic, string $date, string $notes = ''): string
    {
        $when = \Illuminate\Support\Carbon::parse($date)->format('F d, Y');
        $body = match ($type) {
            'delay' => "Delay notice: {$topic} on {$when}. Please expect a later departure and wait for checkpoint updates.",
            'schedule' => "Schedule announcement: {$topic}, effective {$when}. Please check Available Trips before you travel.",
            default => "Service advisory: {$topic} on {$when}. Please plan your trip accordingly.",
        };

        return trim($body.($notes !== '' ? "\n\n{$notes}" : '')."\n\nSalamat po. PASADA");
    }
}
