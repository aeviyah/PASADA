<?php

use App\Models\FareRule;
use App\Models\RailRoute;
use App\Models\Station;
use App\Models\Trip;
use App\Models\Trolley;
use App\Models\User;
use App\Services\TripService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(Tests\TestCase::class, RefreshDatabase::class)->in('Feature');

function makeUser(string $role, ?string $email = null): User
{
    static $n = 0;
    $n++;

    return User::create([
        'name' => 'Test Person', 'email' => $email ?? "{$role}{$n}@example.test",
        'password' => 'Secret#Passw0rd', 'role' => $role, 'email_verified_at' => now(),
    ]);
}

/** @return array{trip: Trip, stations: array, driver: User, admin: User} */
function makeWorld(int $capacity = 3): array
{
    static $n = 0;
    $n++;
    $route = RailRoute::create(['name' => "Line {$n}"]);
    $stations = [];

    foreach (['A', 'B', 'C'] as $i => $letter) {
        $stations[] = $station = Station::create(['name' => "{$letter}{$n}"]);
        $route->stations()->attach($station->id, ['sequence_number' => $i + 1]);
    }

    FareRule::create(['route_id' => $route->id, 'base_fare' => 15, 'per_station' => 5]);
    $driver = makeUser('driver');
    $trolley = Trolley::create([
        'fleet_number' => "F{$n}", 'plate' => 'AB '.(1000 + $n), 'model' => 'Test',
        'capacity' => $capacity, 'status' => 'active', 'driver_id' => $driver->driverProfile->id,
    ]);
    $trip = app(TripService::class)->schedule([
        'route_id' => $route->id, 'trolley_id' => $trolley->id, 'driver_id' => $driver->driverProfile->id,
        'departs_at' => now()->addDay()->toDateTimeString(), 'arrives_at' => now()->addDay()->addHour()->toDateTimeString(),
    ]);

    return ['trip' => $trip, 'stations' => $stations, 'driver' => $driver, 'admin' => makeUser('admin')];
}

function book(array $world, User $passenger, array $riders = ['Juan Cruz'])
{
    return app(App\Services\BookingService::class)->book(
        $passenger->passengerProfile, $world['trip']->id,
        $world['stations'][0]->id, $world['stations'][2]->id, $riders
    );
}
