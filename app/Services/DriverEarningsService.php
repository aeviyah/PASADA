<?php

namespace App\Services;

use App\Models\DriverEarning;
use App\Models\DriverProfile;
use App\Models\DriverPayout;
use App\Models\Trip;
use App\Models\User;

/** Compatibility facade; the canonical earning and payout rules live in EarningsService. */
class DriverEarningsService
{
    public function __construct(private EarningsService $earnings) {}

    public function computeForTrip(Trip $trip): DriverEarning
    {
        return $this->earnings->recordFor($trip);
    }

    public function pay(int $driverId, array $earningIds = []): DriverPayout
    {
        $driver = DriverProfile::findOrFail($driverId);
        $admin = auth()->user();
        abort_unless($admin instanceof User && $admin->isAdmin(), 403);

        if ($earningIds) {
            $allowed = $driver->earnings()->whereIn('id', $earningIds)->where('status', 'pending')->pluck('id')->all();
            abort_unless(count($allowed) === count(array_unique($earningIds)), 422, 'Some selected earnings are not payable.');
        }

        return $this->earnings->payout($driver, $admin);
    }
}
