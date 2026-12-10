<?php

namespace App\Policies;

use App\Models\DriverEarning;
use App\Models\User;

class DriverEarningPolicy
{
    public function viewAny(User $user): bool { return $user->hasAnyRole(['admin', 'auditor', 'driver']); }
    public function view(User $user, DriverEarning $earning): bool
    {
        return $user->hasAnyRole(['admin', 'auditor']) || ($user->hasRole('driver') && $earning->driver?->user_id === $user->id);
    }
    public function create(User $user): bool { return $user->hasRole('admin'); }
    public function update(User $user, DriverEarning $earning): bool { return false; }
    public function delete(User $user, DriverEarning $earning): bool { return false; }
}
