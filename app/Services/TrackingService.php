<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Trip;

class TrackingService
{
    /** Public-safe tracking payload: no names, fares, passenger details or QR tokens. */
    public function publicStatus(string $reference): ?array
    {
        $trip = Trip::with(['route.stations'])->where('reference', strtoupper(trim($reference)))->first();
        if (! $trip) {
            $booking = Booking::with('trip.route.stations')->where('reference', strtoupper(trim($reference)))->first();
            $trip = $booking?->trip;
        }
        if (! $trip) return null;

        $last = $trip->trackingUpdates()->with('station')->latest('created_at')->first();
        $stations = $trip->route->stations;
        $total = max(1, $stations->count());
        $progress = $trip->current_sequence ? min(100, (int) round(($trip->current_sequence / $total) * 100)) : 0;

        return [
            'reference' => $trip->reference,
            'route' => $trip->route->name,
            'status' => $trip->status->getLabel(),
            'departure' => $trip->departs_at?->format('M d, Y h:i A'),
            'last_station' => $last?->station?->name,
            'last_update' => $last?->created_at?->diffForHumans(),
            'stations' => $stations->pluck('name')->all(),
            'progress' => $progress,
            'note' => 'Positions are driver-reported checkpoints, not GPS.',
        ];
    }
}
