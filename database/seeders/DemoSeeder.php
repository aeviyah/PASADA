<?php

namespace Database\Seeders;

use App\Enums\TripStatus;
use App\Models\{Booking, BoardingRecord, AlightingRecord, FareRule, Route, Station, Trip, Trolley, User};
use App\Services\{BookingService, IdGenerator, PaymentService, DriverEarningsService};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/** DEMO DATA ONLY. Disabled when APP_DEMO=false. */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $pw = config('pasada.demo_password');
        $mk = function (string $name, string $email, string $role) use ($pw) {
            $u = User::updateOrCreate(['email' => $email], ['name' => $name, 'password' => $pw, 'is_active' => true, 'email_verified_at' => now(), 'phone' => '09'.random_int(100000000, 999999999)]);
            $u->syncRoles([$role]);

            return $u;
        };
        $mk('Demo Admin', 'admin@pasada.test', 'admin');
        $mk('Demo Auditor', 'auditor@pasada.test', 'auditor');

        $skits = [];
        foreach (range(1, 6) as $i) {
            $skits[] = Trolley::firstOrCreate(['skit_code' => sprintf('SKT-%04d', $i)], ['fleet_number' => sprintf('F-%02d', $i), 'plate_number' => 'PNR-'.(100 + $i), 'nickname' => 'Skit '.$i, 'model' => 'Bamboo Rail Cart', 'capacity' => 8 + $i, 'status' => $i === 6 ? 'maintenance' : 'active']);
        }

        $drivers = [];
        foreach (['Juan Dela Cruz', 'Pedro Santos', 'Mario Reyes', 'Jose Ramos', 'Andres Garcia'] as $i => $n) {
            $d = $mk($n, 'driver'.($i + 1).'@pasada.test', 'driver');
            if (! $d->driverProfile) {
                $d->driverProfile()->create(['driver_code' => IdGenerator::next('DRV', 'driver_profiles', 'driver_code'), 'license_no' => 'N01-23-'.random_int(100000, 999999), 'trolley_id' => $skits[$i]->id]);
            }
            $drivers[] = $d;
        }

        $passengers = [];
        foreach (range(1, 30) as $i) {
            $p = $mk('Passenger Demo '.chr(64 + ($i % 26 ?: 26)).' '.$i, "passenger$i@pasada.test", 'passenger');
            if (! $p->passengerProfile) {
                $p->passengerProfile()->create(['passenger_code' => IdGenerator::next('PSG', 'passenger_profiles', 'passenger_code')]);
            }
            $passengers[] = $p;
        }

        $routes = [];
        $names = [['Poblacion – Riverside Line', ['Poblacion', 'Market', 'Church', 'Plaza', 'School', 'Riverside']], ['Bayan – Hillside Loop', ['Bayan', 'Bridge', 'Farm', 'Mill', 'Chapel', 'Orchard', 'Hillside']]];
        foreach ($names as $ri => [$rname, $stops]) {
            $r = Route::firstOrCreate(['code' => 'R'.($ri + 1)], ['name' => $rname, 'description' => 'Demo route', 'is_active' => true]);
            foreach ($stops as $si => $s) {
                $st = Station::firstOrCreate(['code' => "S{$ri}{$si}"], ['name' => $s]);
                $r->stations()->syncWithoutDetaching([$st->id => ['sequence_number' => $si + 1, 'minutes_from_start' => $si * 6, 'is_checkpoint' => true]]);
            }
            $ids = $r->stations()->pluck('stations.id')->all();
            FareRule::firstOrCreate(['route_id' => $r->id, 'from_station_id' => $ids[0], 'to_station_id' => end($ids)], ['amount' => 60]);
            $routes[] = $r->load('stations');
        }

        // 3 weeks of past trips (events off: the "future departure" rule is for new real trips)
        Trip::withoutEvents(function () use ($routes, $drivers, $skits, $passengers) {
            for ($day = -21; $day <= 3; $day++) {
                foreach ($drivers as $di => $drv) {
                    $route = $routes[$di % 2];
                    $dep = now()->addDays($day)->setTime(7 + $di * 2, 0);
                    $past = $dep->isPast();
                    $trip = Trip::create(['trip_code' => IdGenerator::next('TRP', 'trips', 'trip_code', false, 3).'-'.$dep->format('md'), 'route_id' => $route->id, 'trolley_id' => $skits[$di]->id,
                        'driver_id' => $drv->id, 'departure_at' => $dep, 'arrival_at' => (clone $dep)->addMinutes(50), 'status' => $past ? TripStatus::Completed : TripStatus::Scheduled]);
                    $stations = $route->stations->pluck('id')->values();
                    foreach (collect($passengers)->random(random_int(2, 5)) as $p) {
                        $o = random_int(0, count($stations) - 2);
                        $d = random_int($o + 1, count($stations) - 1);
                        try {
                            $b = $past ? $this->manual($p, $trip, $route, $stations[$o], $stations[$d]) : app(BookingService::class)->create($p, $trip, $stations[$o], $stations[$d], [$p->name]);
                            Booking::whereKey($b->id)->update(['created_at' => (clone $dep)->subDay()]);
                            if (random_int(1, 10) > 1) {
                                $pay = app(PaymentService::class)->record($b, ['cash', 'gcash'][random_int(0, 1)], null, $drivers[0]->id);
                                \App\Models\Payment::whereKey($pay->id)->update(['paid_at' => (clone $dep)->subHours(3)]);
                                if ($past) {
                                    $rider = $b->riders()->first();
                                    BoardingRecord::create(['booking_passenger_id' => $rider->id, 'trip_id' => $trip->id, 'station_id' => $stations[$o], 'driver_id' => $drv->id, 'boarded_at' => $dep]);
                                    AlightingRecord::create(['booking_passenger_id' => $rider->id, 'trip_id' => $trip->id, 'station_id' => $stations[$d], 'driver_id' => $drv->id, 'alighted_at' => (clone $dep)->addMinutes(40)]);
                                    $rider->ticket()->update(['status' => 'used']);
                                }
                            }
                        } catch (\Throwable) {
                        }
                    }
                    if ($past) {
                        app(DriverEarningsService::class)->computeForTrip($trip);
                        $trip->bookings()->where('status', 'confirmed')->update(['status' => 'completed']);
                    }
                }
            }
        });
    }

    /** Past trips cannot go through BookingService (cutoff rules), so history is built directly. */
    private function manual(User $p, Trip $trip, Route $route, int $o, int $d): Booking
    {
        $fare = app(\App\Services\FareService::class)->perRider($route, $o, $d);
        $b = Booking::create(['booking_code' => IdGenerator::next('BKG', 'bookings', 'booking_code', true), 'trip_id' => $trip->id, 'passenger_id' => $p->id,
            'origin_station_id' => $o, 'destination_station_id' => $d, 'quantity' => 1, 'fare_per_rider' => $fare, 'total_fare' => $fare, 'status' => 'pending']);
        $r = $b->riders()->create(['name' => $p->name]);
        $tok = \Illuminate\Support\Str::random(48);
        \App\Models\QrTicket::create(['booking_passenger_id' => $r->id, 'ticket_code' => $b->booking_code.'-1', 'token_hash' => \App\Models\QrTicket::hashToken($tok),
            'token_encrypted' => \Illuminate\Support\Facades\Crypt::encryptString($tok), 'status' => 'valid']);

        return $b;
    }
}
