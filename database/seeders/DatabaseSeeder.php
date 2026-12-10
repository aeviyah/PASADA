<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\FareRule;
use App\Models\RailRoute;
use App\Models\Station;
use App\Models\SystemSetting;
use App\Models\Trip;
use App\Models\Trolley;
use App\Models\User;
use App\Services\BoardingService;
use App\Services\BookingService;
use App\Services\EarningsService;
use App\Services\PaymentService;
use App\Services\TripService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * DEMO DATA ONLY. History is produced by calling the real services while the
 * clock is moved back, so every figure on the dashboards is computed.
 */
class DatabaseSeeder extends Seeder
{
    public const PASSWORD = 'PasadaDemo#2026';

    public function run(): void
    {
        $realNow = now();

        foreach (SystemSetting::DEFAULTS as $key => $value) {
            SystemSetting::put($key, $value);
        }

        $admin = $this->user('Ana Reyes', 'admin@pasada.test', 'admin');
        $this->user('Andres Cruz', 'auditor@pasada.test', 'auditor');

        $drivers = collect(['Ben Santos', 'Carlo Dizon', 'Dante Ramos', 'Elmer Flores', 'Fidel Garcia'])
            ->map(fn ($name, $i) => $this->user($name, 'driver'.($i + 1).'@pasada.test', 'driver'));

        $first = ['Maria', 'Jose', 'Liza', 'Mark', 'Grace', 'Paolo'];
        $last = ['Aquino', 'Bautista', 'Castillo', 'Mendoza', 'Navarro'];
        $passengers = collect(range(0, 29))
            ->map(fn ($i) => $this->user($first[$i % 6].' '.$last[$i % 5], 'passenger'.($i + 1).'@pasada.test', 'passenger'));

        $routes = collect([
            'North Line' => ['Depot North', 'Mabini', 'San Roque', 'Riverside', 'Mango Grove', 'Old Bridge', 'North Terminal'],
            'South Line' => ['Depot South', 'Sampaguita', 'Santa Cruz', 'Palengke', 'Chapel', 'South Terminal'],
        ])->map(function (array $names, string $routeName) {
            $route = RailRoute::create(['name' => $routeName]);

            foreach ($names as $i => $name) {
                $route->stations()->attach(Station::create(['name' => $name])->id, ['sequence_number' => $i + 1, 'minutes_from_start' => $i * 6]);
            }

            FareRule::create(['route_id' => $route->id, 'base_fare' => 15, 'per_station' => 5]);

            return $route->load('stations');
        })->values();

        $skits = collect(range(1, 6))->map(fn ($i) => Trolley::create([
            'fleet_number' => 'F-0'.$i,
            'plate' => 'SKT '.(100 + $i),
            'model' => $i % 2 ? 'Bamboo platform' : 'Steel platform',
            'capacity' => $i % 2 ? 10 : 12,
            'status' => $i === 6 ? 'maintenance' : 'active',
            'driver_id' => $i <= 5 ? $drivers[$i - 1]->driverProfile->id : null,
        ]));

        $skits[5]->maintenance()->create(['description' => 'Wheel bearing replacement', 'scheduled_on' => today(), 'cost' => 850]);

        $trips = app(TripService::class);
        $bookings = app(BookingService::class);
        $boarding = app(BoardingService::class);

        // Three weeks of completed history, then a week of upcoming trips.
        for ($day = -21; $day <= 7; $day++) {
            foreach ([0, 1] as $slot) {
                $departs = $realNow->copy()->startOfDay()->addDays($day)->setTime(7 + $slot * 8, 0);

                if ($departs->between($realNow->copy()->subHour(), $realNow->copy()->addHour())) {
                    continue;
                }

                $index = abs($day * 2 + $slot) % 5;
                $driver = $drivers[$index];
                $route = $routes[$slot];

                // "Now" is moved two days before departure so scheduling rules pass.
                $bookedAt = $departs->copy()->subDays(2);
                Carbon::setTestNow($bookedAt->gt($realNow) ? $realNow : $bookedAt);
                $trip = $trips->schedule([
                    'route_id' => $route->id,
                    'trolley_id' => $skits[$index]->id,
                    'driver_id' => $driver->driverProfile->id,
                    'departs_at' => $departs->toDateTimeString(),
                    'arrives_at' => $departs->copy()->addMinutes(45)->toDateTimeString(),
                ]);

                $riders = [];

                for ($n = 0; $n < 3; $n++) {
                    $passenger = $passengers[abs($day * 3 + $slot * 7 + $n * 11) % 30];
                    $booking = $bookings->book(
                        $passenger->passengerProfile, $trip->id,
                        $route->stations->first()->id, $route->stations->last()->id,
                        [$passenger->name]
                    );

                    if ($departs->lt($realNow) || $n < 2) {
                        app(PaymentService::class)->recordCash($booking, $admin);
                        $riders[] = $booking->riders()->with('ticket')->first();
                    }
                }

                if ($departs->lt($realNow)) {
                    Carbon::setTestNow($departs);
                    $this->complete($trip, $riders, $route, $driver, $trips, $boarding);
                }
            }
        }

        Carbon::setTestNow();
        app(EarningsService::class)->payout($drivers[0]->driverProfile, $admin);

        Announcement::create(['title' => 'Welcome to PASADA (demo)', 'body' => 'Please arrive 10 minutes before departure.']);
    }

    private function complete(Trip $trip, array $riders, RailRoute $route, User $driver, TripService $trips, BoardingService $boarding): void
    {
        $trip->load('trolley');
        $trips->transition($trip, \App\Enums\TripStatus::Ready);

        foreach ($riders as $rider) {
            $boarding->board($trip, $rider->ticket->reference, $route->stations->first()->id, $driver);
        }

        $trips->transition($trip, \App\Enums\TripStatus::InService);
        Carbon::setTestNow($trip->arrives_at);

        foreach ($riders as $rider) {
            $boarding->alight($trip, $rider->id, $route->stations->last()->id, $driver);
        }

        $trips->transition($trip, \App\Enums\TripStatus::Arrived);
        $trips->transition($trip, \App\Enums\TripStatus::Completed);
        $driver->driverProfile->attendances()->create(['time_in' => $trip->departs_at->copy()->subHour(), 'time_out' => $trip->arrives_at->copy()->addHour()]);
    }

    private function user(string $name, string $email, string $role): User
    {
        return User::create([
            'name' => $name,
            'email' => $email,
            'password' => self::PASSWORD,
            'role' => $role,
            'is_demo' => true,
            'email_verified_at' => now(),
        ]);
    }
}
