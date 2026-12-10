<?php

namespace App\Listeners;

use App\Models\LoginHistory;
use App\Support\Audit;
use App\Support\Notify;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;

class RecordLogin
{
    public function login(Login $event): void
    {
        $ip = Audit::maskIp(request()->ip());
        $history = LoginHistory::where('user_id', $event->user->id)->where('success', true);

        if ((clone $history)->exists() && ! (clone $history)->where('ip', $ip)->exists()) {
            Notify::user($event->user, 'Security alert', "New sign-in from {$ip}.");
        }

        $this->store($event->user->id, true);
    }

    public function failed(Failed $event): void
    {
        $this->store($event->user?->id, false);
    }

    private function store(?int $userId, bool $success): void
    {
        LoginHistory::create([
            'user_id' => $userId,
            'success' => $success,
            'ip' => Audit::maskIp(request()->ip()),
            'device' => mb_substr((string) request()->userAgent(), 0, 160),
        ]);
    }
}
