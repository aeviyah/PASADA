<?php

namespace App\Http\Controllers;

use App\Services\QrCodeService;
use App\Support\Audit;
use App\Support\Totp;
use Illuminate\Http\Request;

class TwoFactorController extends Controller
{
    public function show(Request $request, QrCodeService $qr)
    {
        $user = $request->user();
        $enrolling = ! $user->two_factor_confirmed_at;

        if ($enrolling && ! $user->two_factor_secret) {
            $user->forceFill(['two_factor_secret' => Totp::secret()])->save();
        }

        $uri = 'otpauth://totp/PASADA:'.rawurlencode($user->email).'?secret='.$user->two_factor_secret.'&issuer=PASADA';

        return view('auth.two-factor', [
            'enrolling' => $enrolling,
            'secret' => $enrolling ? $user->two_factor_secret : null,
            'qr' => $enrolling ? $qr->svgDataUri($uri) : null,
        ]);
    }

    public function verify(Request $request)
    {
        $data = $request->validate(['code' => ['required', 'digits:6']]);
        $user = $request->user();

        if (! $user->two_factor_secret || ! Totp::verify($user->two_factor_secret, $data['code'])) {
            return back()->withErrors(['code' => 'Wrong or expired code.']);
        }

        if (! $user->two_factor_confirmed_at) {
            $user->forceFill(['two_factor_confirmed_at' => now()])->save();
            Audit::log('2fa.enabled', $user->email);
        }

        $request->session()->regenerate();
        $request->session()->put('two_factor_passed', $user->id);

        return redirect('/'.($user->isStaff() ? 'admin' : $user->role->value));
    }
}
