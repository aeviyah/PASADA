<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\ChatFaqEntry;
use App\Models\DriverEarning;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Support\Str;

/** Rule-based Tagalog/English/Taglish assistant. Works offline (no internet or API key). */
class LocalAssistant
{
    /** audience: all | passenger | driver | admin */
    private function intents(User $u): array
    {
        return [
            ['key' => 'fare', 'aud' => 'all', 'kw' => ['fare', 'magkano', 'presyo', 'price', 'bayad', 'how much'], 'run' => fn () => $this->fareAnswer()],
            ['key' => 'schedule', 'aud' => 'all', 'kw' => ['schedule', 'oras', 'trip', 'umalis', 'departure', 'next', 'kailan', 'biyahe'], 'run' => fn () => $this->scheduleAnswer()],
            ['key' => 'qr', 'aud' => 'all', 'kw' => ['qr', 'ticket', 'tiket', 'scan'], 'run' => fn () => 'Each rider gets one QR ticket after booking. Open **Tickets** in your panel and show the QR to the driver when boarding. A ticket works once only and is revoked if you cancel. / Isang QR ticket bawat sakay; isang beses lang magagamit.'],
            ['key' => 'cancel', 'aud' => 'all', 'kw' => ['cancel', 'kansel', 'refund', 'ikansela'], 'run' => fn () => 'You can cancel from **My Bookings** until '.\App\Models\Setting::get('cancellation_window_minutes', config('pasada.cancellation_window_minutes')).' minutes before departure. Cancelling revokes the QR tickets.'],
            ['key' => 'book', 'aud' => 'passenger', 'kw' => ['book', 'magbook', 'reserve', 'paano mag', 'sakay'], 'run' => fn () => 'Go to **Available Trips**, press **Book**, choose origin and destination, add rider names, then pay. Fare is computed automatically. / Piliin ang trip, origin, destination at mga sakay.'],
            ['key' => 'mybooking', 'aud' => 'passenger', 'kw' => ['my booking', 'booking ko', 'status', 'aking booking'], 'run' => fn () => $this->myBookings($u)],
            ['key' => 'earnings', 'aud' => 'driver', 'kw' => ['earning', 'kita', 'sweldo', 'payout'], 'run' => fn () => $this->myEarnings($u)],
            ['key' => 'driver_howto', 'aud' => 'driver', 'kw' => ['board', 'alight', 'checkpoint', 'manifest', 'offline'], 'run' => fn () => 'Open **Scan** to board or alight a rider by QR or manual code. Post checkpoints while In Service. Offline actions are saved as **Pending sync** and sent automatically when you reconnect.'],
            ['key' => 'collections', 'aud' => 'admin', 'kw' => ['collection', 'revenue', 'kita ngayon', 'sales'], 'run' => fn () => 'Today\'s collection: ₱'.number_format((float) \App\Models\Payment::whereDate('paid_at', today())->sum('amount'), 2)],
        ];
    }

    /** @return array{answer:string, answered:bool} */
    public function answer(string $question, User $u): array
    {
        $q = Str::lower($question);
        $role = $u->hasRole('admin') ? 'admin' : ($u->hasRole('driver') ? 'driver' : 'passenger');

        // Admin-only topics are never answered to passengers/drivers.
        foreach ($this->intents($u) as $i) {
            if ($i['aud'] !== 'all' && $i['aud'] !== $role) {
                if (Str::contains($q, $i['kw']) && $i['aud'] === 'admin') {
                    return ['answer' => 'Sorry, that topic is for administrators only. Please contact the station office.', 'answered' => true];
                }
                continue;
            }
            if (Str::contains($q, $i['kw'])) {
                return ['answer' => ($i['run'])(), 'answered' => true];
            }
        }

        $faq = ChatFaqEntry::where('is_published', true)->whereIn('audience', ['all', $role])->get()
            ->first(fn ($e) => Str::contains($q, array_map('trim', explode(',', Str::lower($e->keywords)))));
        if ($faq) {
            return ['answer' => $faq->body, 'answered' => true];
        }

        return ['answer' => "I'm not sure about that. Please ask the station office, or choose \"Talk to admin\". / Hindi ako sigurado; magtanong po sa station office.", 'answered' => false];
    }

    private function fareAnswer(): string
    {
        $base = \App\Models\Setting::get('base_fare', config('pasada.base_fare'));
        $per = \App\Models\Setting::get('per_station_fare', config('pasada.per_station_fare'));

        return "Fare starts at ₱{$base} plus ₱{$per} per station travelled, unless the route has a fixed fare rule. The exact amount is shown before you book.";
    }

    private function scheduleAnswer(): string
    {
        $t = Trip::with('route')->whereIn('status', ['scheduled', 'ready'])->where('departs_at', '>', now())->orderBy('departs_at')->limit(3)->get();
        if ($t->isEmpty()) {
            return 'There are no upcoming trips posted right now. Please check again later.';
        }

        return "Next departures:\n".$t->map(fn ($x) => '- '.$x->route->name.' at '.$x->departs_at->format('M d, h:i A'))->implode("\n");
    }

    private function myBookings(User $u): string
    {
        $b = Booking::with('trip.route')->where('passenger_id', $u->passengerProfile?->id ?? 0)->latest()->limit(3)->get(); // own records only
        if ($b->isEmpty()) {
            return 'You have no bookings yet.';
        }

        return $b->map(fn ($x) => "- {$x->reference}: {$x->trip->route->name}, {$x->status->getLabel()}")->implode("\n");
    }

    private function myEarnings(User $u): string
    {
        $sum = DriverEarning::where('driver_id', $u->driverProfile?->id ?? 0)->where('status', '!=', 'paid')->sum('amount'); // own records only

        return 'Your unpaid earnings: ₱'.number_format((float) $sum, 2);
    }
}
