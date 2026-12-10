<?php

namespace App\Support;

use App\Models\Trip;
use Illuminate\Support\Collection;

class MapTripPresenter
{
    public static function present(Collection $trips): array
    {
        return $trips->map(function (Trip $trip) {
            $stations = $trip->route?->stations ?? collect();
            $points = $stations->map(fn ($station) => [
                'name' => $station->name,
                'lat' => $station->latitude !== null ? (float) $station->latitude : null,
                'lng' => $station->longitude !== null ? (float) $station->longitude : null,
                'sequence' => (int) $station->pivot->sequence_number,
            ])->values();
            $current = $points->firstWhere('sequence', (int) ($trip->current_sequence ?? 0));

            return [
                'id' => $trip->id,
                'reference' => $trip->reference ?? $trip->trip_code ?? ('TRIP-'.$trip->id),
                'route' => $trip->route?->name ?? 'Route',
                'status' => $trip->status?->getLabel() ?? (string) $trip->status,
                'current' => $current['name'] ?? ($points->first()['name'] ?? 'Not started'),
                'current_sequence' => (int) ($trip->current_sequence ?? 0),
                'points' => $points->all(),
            ];
        })->values()->all();
    }
}
