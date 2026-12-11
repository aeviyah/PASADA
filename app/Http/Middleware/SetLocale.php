<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/** English or Filipino, from the session first, then the signed-in user's saved choice. */
class SetLocale
{
    public const LOCALES = ['en', 'fil'];

    public function handle(Request $request, Closure $next)
    {
        $preferred = $request->session()->get('locale') ?? $request->user()?->locale ?? 'en';
        $locale = in_array($preferred, self::LOCALES, true) ? $preferred : 'en';

        app()->setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}
