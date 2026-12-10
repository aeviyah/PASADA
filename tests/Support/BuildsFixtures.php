<?php

namespace Tests\Support;

use App\Models\{Route, Station, Trip, Trolley, User};
use App\Services\IdGenerator;

trait BuildsFixtures
{
    protected function role(string $role, string $email = null): User
    {
        $u = User::create(['name' => ucfirst($role).' Test', 'email' => $email ?? $role.uniqid().'@t.test', 'password' => 'Str0ng-Password-123', 'role' => $role, 'is_active' => true, 'email_verified_at' => now()]);

        return $u;
    }

    /** @return array{trip:Trip, route:Route, stations:\Illuminate\Support\Collection, driver:User} */
    protected function world(int $capacity = 3): array
    {
        $driver = $this->role('driver');
        $route = Route::create(['code' => 'RT'.uniqid(), 'name' => 'Test Line', 'is_active' => true]);
        $stations = collect(range(1, 4))->map(fn ($i) => Station::create(['code' => 'ST'.uniqid().$i, 'name' => "Stop $i"]));
        foreach ($stations as $i => $s) {
            $route->stations()->attach($s->id, ['sequence_number' => $i + 1, 'minutes_from_start' => $i * 5]);
        }
        $skit = Trolley::create(['skit_code' => 'SKT-'.random_int(1000, 9999), 'fleet_number' => 'F'.uniqid(), 'plate_number' => 'AB'.random_int(100, 999), 'capacity' => $capacity, 'status' => 'active']);
        $trip = Trip::create(['trip_code' => 'TRP-'.uniqid(), 'route_id' => $route->id, 'trolley_id' => $skit->id, 'driver_id' => $driver->driverProfile->id,
            'departure_at' => now()->addDay(), 'arrival_at' => now()->addDay()->addHour(), 'status' => 'scheduled']);

        return compact('trip', 'route', 'stations', 'driver');
    }
}
