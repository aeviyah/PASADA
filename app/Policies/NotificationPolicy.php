<?php

namespace App\Policies;

use App\Models\User;

class NotificationPolicy
{
    public function view(User $user, object $notification): bool
    {
        return (int) ($notification->notifiable_id ?? 0) === (int) $user->id
            && ($notification->notifiable_type ?? null) === User::class;
    }
}
