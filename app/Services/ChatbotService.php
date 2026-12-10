<?php

namespace App\Services;

use App\Models\AiLog;
use App\Models\Announcement;
use App\Models\ChatFaqEntry;
use App\Models\FareRule;
use App\Models\Payment;
use App\Models\SystemSetting;
use App\Models\Trip;
use App\Models\User;

/** Local rule-based assistant (English, Tagalog, Taglish). Needs no internet. */
class ChatbotService
{
    private const INTENTS = [
        'collections' => ['collection', 'koleksyon', 'kita ng kumpanya', 'sales', 'revenue'],
        'earnings' => ['earning', 'sahod', 'kita ko', 'payout'],
        'booking_status' => ['my booking', 'booking ko', 'status ng booking', 'ticket ko', 'my ticket'],
        'cancel' => ['cancel', 'kansel'],
        'fare' => ['fare', 'pamasahe', 'magkano', 'price'],
        'schedule' => ['schedule', 'next trip', 'biyahe', 'oras', 'alis', 'departure'],
        'qr' => ['qr', 'scan', 'ticket'],
        'booking' => ['book', 'reserve', 'pa-book', 'mag-book'],
        'advisory' => ['advisory', 'announcement', 'anunsyo', 'delay'],
    ];

    public function intent(string $message): string
    {
        $text = mb_strtolower($message);

        foreach (self::INTENTS as $intent => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($text, $keyword)) {
                    return $intent;
                }
            }
        }

        return 'unknown';
    }

    public function reply(User $user, string $message): string
    {
        return $this->replyWithEngine($user, $message)['reply'];
    }

    public function replyWithEngine(User $user, string $message): array
    {
        $intent = $this->intent($message);
        $faq = $this->faq($user, $message);
        $intent = $faq ? 'faq' : $intent;
        

        $local = match ($intent) {
            'faq' => $faq->body,
            'collections' => $user->isAdmin()
                ? 'Collected today: PHP '.number_format((float) Payment::whereDate('paid_at', today())->sum('amount'), 2)
                : 'Sorry, that information is for admins only.',
            'earnings' => $this->earnings($user),
            'booking_status' => $this->bookings($user),
            'cancel' => 'You can cancel an unpaid booking at least '.SystemSetting::get('cancel_window_minutes').' minutes before departure (My Bookings). For paid bookings, visit the station office.',
            'fare' => $this->fares(),
            'schedule' => $this->schedule(),
            'qr' => 'Each rider gets one QR ticket. Open My Bookings, view the ticket, and show the QR to the driver. A ticket works once.',
            'booking' => 'Go to Available Trips, press Book, choose your stations and type each rider\'s name. Pay at the station to confirm.',
            'advisory' => Announcement::where('is_published', true)->latest()->first()?->body ?? 'No advisories right now.',
            default => 'Hindi ako sigurado (I am not sure about that). Please ask at the station office.',
        };

        // Current fares, schedules, advisories and account-specific answers stay local and database-grounded.
        if ($intent === 'unknown' && in_array(config('ai.provider'), ['auto', 'openai', 'gemini', 'anthropic'], true)) {
            $online = app(OnlineAssistant::class)->answer($message);
            if ($online) {
                AiLog::create(['user_id' => $user->id, 'intent' => $intent, 'prompt' => $this->safeLogPrompt($message), 'response' => mb_substr($online, 0, 5000), 'engine' => 'online']);
                return ['reply' => $online, 'engine' => 'AI Online'];
            }
        }

        $logResponse = in_array($intent, ['collections', 'earnings', 'booking_status'], true) ? '[private account answer omitted from log]' : mb_substr($local, 0, 5000);
        AiLog::create(['user_id' => $user->id, 'intent' => $intent, 'prompt' => $this->safeLogPrompt($message), 'response' => $logResponse, 'engine' => 'local']);
        return ['reply' => $local, 'engine' => 'Local Assistant'];
    }

    private function safeLogPrompt(string $message): string
    {
        $message = preg_replace('/[A-Z0-9._%+-]+@[A-Z0-9.-]+\\.[A-Z]{2,}/i', '[email removed]', $message);
        $message = preg_replace('/(?:\\+?63|0)\\d[\\d\\s-]{8,}/', '[phone removed]', $message);
        $message = preg_replace('/\\b(?:PSG|DRV|BKG|TRP|RCT|TKT|SKT)-[A-Z0-9-]+\\b/i', '[reference removed]', $message);
        return mb_substr($message, 0, 500);
    }

    /** Admin-written answers, limited to the asker's audience. */
    private function faq(User $user, string $message): ?ChatFaqEntry
    {
        $text = mb_strtolower($message);
        $audience = $user->isAdmin() ? ['all', 'admin'] : ['all', $user->role->value];

        return ChatFaqEntry::where('is_published', true)->whereIn('audience', $audience)->get()
            ->first(fn (ChatFaqEntry $entry) => collect(explode(',', mb_strtolower($entry->keywords)))
                ->map(fn ($word) => trim($word))->filter()
                ->contains(fn ($word) => str_contains($text, $word)));
    }

    private function earnings(User $user): string
    {
        if (! $user->driverProfile) {
            return 'Earnings are only shown to the driver who owns them.';
        }

        $pending = (float) $user->driverProfile->earnings()->where('status', 'pending')->sum('amount');

        return 'Your unpaid earnings: PHP '.number_format($pending, 2);
    }

    private function bookings(User $user): string
    {
        if (! $user->passengerProfile) {
            return 'Booking status is available in the passenger portal.';
        }

        $lines = $user->passengerProfile->bookings()->latest()->limit(3)->get()
            ->map(fn ($b) => "{$b->reference}: {$b->status->getLabel()}");

        return $lines->isEmpty() ? 'You have no bookings yet.' : $lines->implode("\n");
    }

    private function fares(): string
    {
        $lines = FareRule::with('route')->get()->map(
            fn ($r) => "{$r->route->name}: from PHP {$r->base_fare}, plus PHP {$r->per_station} per extra station"
        );

        return $lines->isEmpty() ? 'No fares are published yet.' : $lines->implode("\n");
    }

    private function schedule(): string
    {
        $lines = Trip::with('route')->where('status', 'scheduled')->where('departs_at', '>', now())
            ->orderBy('departs_at')->limit(3)->get()
            ->map(fn ($t) => $t->departs_at->format('M d g:i A').' - '.$t->route->name);

        return $lines->isEmpty() ? 'No upcoming trips are scheduled.' : "Next trips:\n".$lines->implode("\n");
    }
}
