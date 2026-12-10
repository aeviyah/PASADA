<?php

namespace App\Services;

use App\Models\RailRoute;
use DomainException;

class FareService
{
    /** Fare per rider: base fare plus a per-station charge for each station after the first hop. */
    public function quote(RailRoute $route, int $originId, int $destinationId): float
    {
        $sequence = $route->stations()->get()->mapWithKeys(
            fn ($station) => [$station->id => (int) $station->pivot->sequence_number]
        );

        if (! isset($sequence[$originId], $sequence[$destinationId])) {
            throw new DomainException('Both stations must be on this route.');
        }

        if ($sequence[$originId] >= $sequence[$destinationId]) {
            throw new DomainException('The origin must come before the destination.');
        }

        $rule = $route->fareRule()->first();

        if (! $rule) {
            throw new DomainException('This route has no fare rule yet.');
        }

        $hops = $sequence->filter(
            fn ($n) => $n > $sequence[$originId] && $n <= $sequence[$destinationId]
        )->count();

        return round((float) $rule->base_fare + max(0, $hops - 1) * (float) $rule->per_station, 2);
    }
}
