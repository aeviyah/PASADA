<?php

namespace App\Services;

use App\Enums\EarningStatus;
use App\Models\DriverEarning;
use App\Models\DriverPayout;
use App\Models\DriverProfile;
use App\Models\SystemSetting;
use App\Models\Trip;
use App\Models\User;
use App\Support\Audit;
use App\Support\Notify;
use DomainException;
use Illuminate\Support\Facades\DB;

class EarningsService
{
    public function recordFor(Trip $trip): DriverEarning
    {
        $perTrip = (float) SystemSetting::get('earning_per_trip');
        $perRider = (float) SystemSetting::get('earning_per_rider');
        $riders = DB::table('boarding_records')
            ->join('booking_passengers', 'booking_passengers.id', '=', 'boarding_records.booking_passenger_id')
            ->join('bookings', 'bookings.id', '=', 'booking_passengers.booking_id')
            ->where('bookings.trip_id', $trip->id)
            ->count();

        return DriverEarning::firstOrCreate(['trip_id' => $trip->id], [
            'driver_id' => $trip->driver_id,
            'amount' => round($perTrip + $perRider * $riders, 2),
            'rule_snapshot' => ['per_trip' => $perTrip, 'per_rider' => $perRider, 'riders' => $riders],
            'status' => EarningStatus::Pending,
        ]);
    }

    /** Pays every unpaid earning of one driver. A unique key stops double payment. */
    public function payout(DriverProfile $driver, User $admin): DriverPayout
    {
        if (! $admin->isAdmin()) {
            throw new DomainException('Only an admin can process payouts.');
        }

        $payout = DB::transaction(function () use ($driver, $admin) {
            $earnings = $driver->earnings()->where('status', EarningStatus::Pending)->lockForUpdate()->get();

            if ($earnings->isEmpty()) {
                throw new DomainException('This driver has no unpaid earnings.');
            }

            $payout = DriverPayout::create([
                'driver_id' => $driver->id,
                'total' => $earnings->sum(fn ($e) => (float) $e->amount),
                'processed_by' => $admin->id,
                'paid_at' => now(),
            ]);

            foreach ($earnings as $earning) {
                $payout->items()->create(['driver_earning_id' => $earning->id]);
                $earning->update(['status' => EarningStatus::Paid]);
            }

            return $payout;
        });

        Audit::log('payout.processed', $driver->code, 'PHP '.$payout->total);
        Notify::user($driver->user, 'Payout processed', 'PHP '.number_format((float) $payout->total, 2).' was paid.');

        return $payout;
    }
}
