<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class PreferenceController extends Controller
{
    public function locale(Request $request, string $locale)
    {
        abort_unless(in_array($locale, SetLocale::LOCALES, true), 404);

        $request->session()->put('locale', $locale);
        $request->user()?->forceFill(['locale' => $locale])->saveQuietly();

        return redirect()->back(fallback: route('home'));
    }

    public function theme(Request $request)
    {
        $data = $request->validate(['theme' => ['required', 'in:light,dark,system']]);
        $request->user()->forceFill(['theme_preference' => $data['theme']])->saveQuietly();

        return response()->noContent();
    }

    /** "Log out other devices": needs the current password and the AuthenticateSession middleware. */
    public function logoutOthers(Request $request)
    {
        $request->validate(['password' => ['required', 'string']]);

        if (! Hash::check($request->password, $request->user()->password)) {
            throw ValidationException::withMessages(['password' => __('pasada.wrong_password')]);
        }

        Auth::logoutOtherDevices($request->password);
        \App\Support\Audit::log('security.logout_other_devices');

        return redirect()->back(fallback: route('home'))->with('status', __('pasada.others_logged_out'));
    }
}
