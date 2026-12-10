<?php

namespace App\Filament\Passenger\Pages;

use App\Models\QrTicket;
use App\Services\QrCodeService;
use Filament\Pages\Page;
use Livewire\Attributes\Url;

class Tickets extends Page
{
    protected static ?string $slug = 'tickets';

    protected static ?string $navigationIcon = 'heroicon-o-qr-code';

    protected static string $view = 'filament.passenger.tickets';

    #[Url(as: 'booking')]
    public ?int $bookingId = null;

    protected function getViewData(): array
    {
        $profile = auth()->user()->passengerProfile;
        $qr = app(QrCodeService::class);

        $tickets = QrTicket::query()
            ->with('rider.booking.trip.route', 'rider.booking.origin', 'rider.booking.destination')
            ->whereHas('rider.booking', fn ($q) => $q->where('passenger_id', $profile->id)
                ->when($this->bookingId, fn ($q) => $q->where('id', $this->bookingId)))
            ->latest('id')->limit(24)->get();

        return [
            'code' => $profile->code,
            'tickets' => $tickets->map(fn (QrTicket $t) => ['ticket' => $t, 'qr' => $qr->svgDataUri($qr->token($t))]),
        ];
    }
}
