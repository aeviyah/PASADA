<?php

namespace App\Services;

use App\Models\Trip;

class CapacityService
{
    /** Must be called inside a transaction after locking the trip row. */
    public function remaining(Trip $trip): int
    {
        $taken = (int) $trip->bookings()->where('status', '!=', 'cancelled')->sum('quantity');

        return max(0, (int) $trip->trolley->capacity - $taken);
    }
}
