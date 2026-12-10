<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function viewAny(User $user): bool { return $user->hasAnyRole(['admin', 'auditor', 'driver', 'passenger']); }
    public function view(User $user, Booking $booking): bool
    {
        if ($user->hasAnyRole(['admin', 'auditor'])) return true;
        if ($user->hasRole('passenger')) return $booking->passenger?->user_id === $user->id;
        if ($user->hasRole('driver')) return $booking->trip?->driver_id === $user->driverProfile?->id;
        return false;
    }
    public function create(User $user): bool { return $user->hasAnyRole(['admin', 'passenger']); }
    public function update(User $user, Booking $booking): bool { return $user->hasRole('admin'); }
    public function delete(User $user, Booking $booking): bool { return false; }
}
