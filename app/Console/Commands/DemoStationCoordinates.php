<?php

namespace App\Console\Commands;

use App\Models\Station;
use Illuminate\Console\Command;

/** Opt-in, non-destructive: fills ONLY empty latitude/longitude on the seeded demo stations so the Fleet map can draw. */
class DemoStationCoordinates extends Command
{
    protected $signature = 'pasada:demo-coordinates';

    protected $description = 'Fill empty coordinates for the demo stations (never overwrites values an admin entered)';

    private const NORTH = ['Depot North', 'Mabini', 'San Roque', 'Riverside', 'Mango Grove', 'Old Bridge', 'North Terminal'];

    private const SOUTH = ['Depot South', 'Sampaguita', 'Santa Cruz', 'Palengke', 'Chapel', 'South Terminal'];

    public function handle(): int
    {
        $n = 0;
        // Demo layout near General Trias, Cavite: North Line climbs in latitude, South Line descends.
        foreach (self::NORTH as $i => $name) {
            $n += $this->fill($name, 14.3860 + $i * 0.0042, 120.8810 + $i * 0.0016);
        }
        foreach (self::SOUTH as $i => $name) {
            $n += $this->fill($name, 14.3800 - $i * 0.0040, 120.8790 + $i * 0.0018);
        }
        $this->info("Filled {$n} station(s). Existing coordinates were left untouched.");

        return self::SUCCESS;
    }

    private function fill(string $name, float $lat, float $lng): int
    {
        return Station::where('name', $name)->whereNull('latitude')->whereNull('longitude')->update(['latitude' => round($lat, 6), 'longitude' => round($lng, 6)]);
    }
}
