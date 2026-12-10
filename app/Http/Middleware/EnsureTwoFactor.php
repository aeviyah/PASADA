<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Admins must pass TOTP; drivers only if they turned it on. */
class EnsureTwoFactor
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        $required = ($user->isAdmin() && config('pasada.admin_2fa')) || $user->two_factor_confirmed_at;

        if ($required && $request->session()->get('two_factor_passed') !== $user->id) {
            return redirect()->route('two-factor.show');
        }

        return $next($request);
    }
}
