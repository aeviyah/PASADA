<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** English or Filipino, from the session first, then the signed-in user's saved choice. */
class SetLocale
{
    public const LOCALES = ['en', 'fil'];

    public function handle(Request $request, Closure $next)
    {
        $locale = $request->session()->get('locale') ?? $request->user()?->locale ?? 'en';
        app()->setLocale(in_array($locale, self::LOCALES, true) ? $locale : 'en');

        return $next($request);
    }
}
