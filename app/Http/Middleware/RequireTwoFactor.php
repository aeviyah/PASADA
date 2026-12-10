<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Admins must pass TOTP (mandatory). Drivers/passengers may enable it voluntarily at /two-factor. */
class RequireTwoFactor
{
    public function handle(Request $request, Closure $next)
    {
        $u = $request->user();
        if ($u && config('pasada.admin_2fa') && $u->hasRole('admin') && ! $request->session()->get('2fa_ok')
            && ! $request->routeIs('two-factor*') && ! $request->routeIs('filament.*.auth.logout')) {
            return redirect()->route('two-factor');
        }

        return $next($request);
    }
}
