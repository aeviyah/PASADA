<?php

use App\Support\Totp;

it('matches the RFC 6238 test vectors', function () {
    $secret = 'GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ'; // base32 of "12345678901234567890"

    expect(Totp::code($secret, 59))->toBe('287082')
        ->and(Totp::code($secret, 1111111109))->toBe('081804')
        ->and(Totp::code($secret, 2000000000))->toBe('279037');
});
