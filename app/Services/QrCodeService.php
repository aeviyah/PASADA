<?php

namespace App\Services;

use App\Models\BookingPassenger;
use App\Models\QrTicket;
use App\Support\Reference;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

/**
 * Tokens are never stored. Each one is derived from the app key and a random
 * nonce; only its SHA-256 hash is saved for lookup.
 */
class QrCodeService
{
    public function issue(BookingPassenger $rider): QrTicket
    {
        $reference = Reference::dated(QrTicket::class, 'TKT');
        $nonce = Str::random(32);

        return $rider->ticket()->create([
            'reference' => $reference,
            'nonce' => $nonce,
            'token_hash' => hash('sha256', $this->derive($reference, $nonce)),
            'status' => 'valid',
        ]);
    }

    public function token(QrTicket $ticket): string
    {
        return $this->derive($ticket->reference, $ticket->nonce);
    }

    public function find(string $token): ?QrTicket
    {
        return QrTicket::query()->where('token_hash', hash('sha256', trim($token)))->first();
    }

    public function svgDataUri(string $content, int $size = 180): string
    {
        $svg = (string) QrCode::format('svg')->size($size)->margin(1)->generate($content);

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }

    private function derive(string $reference, string $nonce): string
    {
        return hash_hmac('sha256', 'ticket|'.$reference.'|'.$nonce, (string) config('app.key'));
    }
}
