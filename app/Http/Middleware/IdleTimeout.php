<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IdleTimeout
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $limit = (int) config('pasada.idle_timeout_minutes', 30) * 60;
            $last = $request->session()->get('last_activity');
            if ($last && time() - $last > $limit) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect('/')->with('status', 'Logged out after inactivity.');
            }
            if (! $request->is('livewire/*') || ! $last) { // background polling must not keep a session alive
                $request->session()->put('last_activity', time());
            }
        }

        return $next($request);
    }
}
