<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Trip;
use App\Models\Trolley;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Builds the data behind the Station Hall display and the Fleet map.
 *
 * Everything here is computed from real rows: capacity comes from the skit,
 * occupied seats from non-cancelled bookings (the same rule CapacityService
 * enforces), stops from route_stations, and the vehicle position from the last
 * checkpoint the driver reported. There is NO GPS feed in this system, so the
 * payload says so (`live_gps => false`) and the UI labels the map "Route Preview".
 */
class StationHallService
{
    public const ACTIVE = ['scheduled', 'ready', 'in_service', 'delayed'];

    /** Slides for the Station Hall carousel: one per upcoming/active trip. */
    public function slides(int $limit = 12): array
    {
        return $this->activeTrips($limit)->map(fn (Trip $t) => $this->summary($t))->values()->all();
    }

    public function activeTrips(int $limit = 12): Collection
    {
        return Trip::with(['route.stations', 'trolley', 'driver.user'])
            ->withSum(['bookings as seats_taken' => fn ($q) => $q->where('status', '!=', 'cancelled')], 'quantity')
            ->whereIn('status', self::ACTIVE)
            ->where(fn ($q) => $q->where('departs_at', '>', now()->subHours(3)))
            ->orderBy('departs_at')->limit($limit)->get();
    }

    public function summary(Trip $trip): array
    {
        $stations = $trip->route?->stations ?? collect();
        $capacity = (int) ($trip->trolley?->capacity ?? 0);
        $taken = (int) ($trip->seats_taken ?? $trip->seatsTaken());
        $free = max(0, $capacity - $taken);
        $status = $trip->status?->value ?? (string) $trip->status;

        return [
            'trip' => $trip->reference,
            'skit' => $trip->trolley?->code,
            'fleet' => $trip->trolley?->fleet_number,
            'driver' => $trip->driver?->user?->name,
            'driver_code' => $trip->driver?->code,
            'model' => $trip->trolley?->model,
            'route' => $trip->route?->name,
            'origin' => $stations->first()?->name,
            'destination' => $stations->last()?->name,
            'direction' => $this->direction($trip),
            'capacity' => $capacity,
            'occupied' => min($taken, $capacity),
            'available' => $free,
            'departs_at' => $trip->departs_at?->toIso8601String(),
            'departs_label' => $trip->departs_at?->format('g:i A'),
            'departs_date' => $trip->departs_at?->translatedFormat('D, M j'),
            'trip_status' => $status,
            'trip_status_label' => $trip->status?->getLabel() ?? $status,
            'availability' => $this->availability($status, $capacity, $free),
        ];
    }

    /** Available | Almost Full | Full | Boarding | Departed (keys are translated in the UI). */
    public function availability(string $tripStatus, int $capacity, int $free): string
    {
        return match (true) {
            in_array($tripStatus, ['in_service', 'arrived', 'completed'], true) => 'departed',
            $tripStatus === 'ready' => 'boarding',
            $capacity > 0 && $free <= 0 => 'full',
            $capacity > 0 && $free <= max(1, (int) ceil($capacity * 0.2)) => 'almost_full',
            default => 'available',
        };
    }

    /**
     * northbound | southbound | null. Uses station coordinates when the admin has
     * entered them, otherwise the route name; never invents a direction.
     */
    public function direction(Trip $trip): ?string
    {
        $stations = $trip->route?->stations ?? collect();
        $first = $stations->first();
        $last = $stations->last();

        if ($first && $last && $first->latitude !== null && $last->latitude !== null && (float) $first->latitude !== (float) $last->latitude) {
            return (float) $last->latitude > (float) $first->latitude ? 'northbound' : 'southbound';
        }

        $name = strtolower((string) $trip->route?->name);

        return match (true) {
            str_contains($name, 'north') => 'northbound',
            str_contains($name, 'south') => 'southbound',
            default => null,
        };
    }

    /** Skit cards for the Fleet page, each with the trip it is attached to (active first). */
    public function fleet(): Collection
    {
        $trips = $this->activeTrips(60)->groupBy('trolley_id');

        return Trolley::with('driver.user')->orderBy('code')->get()->map(function (Trolley $t) use ($trips) {
            $trip = $trips->get($t->id)?->first();

            return ['trolley' => $t, 'trip' => $trip, 'summary' => $trip ? $this->summary($trip) : null];
        });
    }

    /** Vehicle detail + map payload. Privacy depends on who is asking. */
    public function vehicle(Trolley $trolley, ?User $viewer): array
    {
        $trip = $this->activeTrips(60)->firstWhere('trolley_id', $trolley->id);
        $base = [
            'skit' => $trolley->code,
            'fleet' => $trolley->fleet_number,
            'model' => $trolley->model,
            'capacity' => (int) $trolley->capacity,
            'status' => $trolley->status?->getLabel() ?? (string) $trolley->status,
            'assigned_driver' => $trolley->driver?->user?->name,
        ];

        if (! $trip) {
            return $base + ['trip' => null, 'map' => null, 'live_gps' => false];
        }

        return $base + [
            'trip' => $this->summary($trip),
            'map' => $this->map($trip, $viewer),
            'live_gps' => false,
        ];
    }

    public function map(Trip $trip, ?User $viewer): array
    {
        $stations = ($trip->route?->stations ?? collect())->values();
        $current = (int) ($trip->current_sequence ?? 0);
        $next = $stations->first(fn ($s) => (int) $s->pivot->sequence_number > $current);
        $audience = $this->audience($trip, $viewer);

        $boarding = $dropoff = [];
        $mine = ['boarding' => null, 'dropoff' => null];

        if ($audience !== 'public') {
            $bookings = Booking::where('trip_id', $trip->id)->where('status', '!=', 'cancelled');
            if ($audience === 'passenger') {
                $bookings->where('passenger_id', $viewer->passengerProfile?->id);
            }
            foreach ($bookings->get(['origin_station_id', 'destination_station_id', 'quantity']) as $b) {
                $boarding[$b->origin_station_id] = ($boarding[$b->origin_station_id] ?? 0) + (int) $b->quantity;
                $dropoff[$b->destination_station_id] = ($dropoff[$b->destination_station_id] ?? 0) + (int) $b->quantity;
            }
        }

        $points = $stations->map(function ($s, $i) use ($stations, $current, $next, $trip, $boarding, $dropoff) {
            $seq = (int) $s->pivot->sequence_number;

            return [
                'id' => $s->id,
                'name' => $s->name,
                'landmark' => $s->landmark,
                'lat' => $s->latitude !== null ? (float) $s->latitude : null,
                'lng' => $s->longitude !== null ? (float) $s->longitude : null,
                'sequence' => $seq,
                'kind' => $i === 0 ? 'origin' : ($i === $stations->count() - 1 ? 'destination' : 'stop'),
                'passed' => $current > 0 && $seq <= $current,
                'is_current' => $current > 0 && $seq === $current,
                'is_next' => $next && $next->id === $s->id,
                'eta' => $trip->departs_at?->copy()->addMinutes((int) $s->pivot->minutes_from_start)->format('g:i A'),
                'boarding' => $boarding[$s->id] ?? 0,
                'dropoff' => $dropoff[$s->id] ?? 0,
            ];
        })->all();

        return [
            'route' => $trip->route?->name,
            'direction' => $this->direction($trip),
            'points' => $points,
            'has_coordinates' => collect($points)->every(fn ($p) => $p['lat'] !== null && $p['lng'] !== null) && count($points) > 1,
            'current_sequence' => $current,
            'audience' => $audience,
            'eta_basis' => 'scheduled',
        ];
    }

    /** public (no passenger data) | passenger (own seats only) | staff (aggregate counts, no names). */
    public function audience(Trip $trip, ?User $viewer): string
    {
        if (! $viewer) {
            return 'public';
        }
        if ($viewer->isStaff() || ($viewer->hasRole('driver') && $viewer->driverProfile?->id === $trip->driver_id)) {
            return 'staff';
        }

        return $viewer->hasRole('passenger') ? 'passenger' : 'public';
    }
}
