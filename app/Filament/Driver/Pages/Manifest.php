<?php

namespace App\Filament\Driver\Pages;

use App\Filament\Concerns\Ui;
use App\Models\Trip;
use App\Services\BoardingService;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Url;

class Manifest extends Page
{
    protected static ?string $slug = 'manifest';

    protected static ?string $title = 'Scan, board and alight';

    protected static ?string $navigationIcon = 'heroicon-o-qr-code';

    protected static string $view = 'filament.driver.manifest';

    #[Url(as: 'trip')]
    public ?int $tripId = null;

    public ?int $stationId = null;

    public string $code = '';

    public function mount(): void
    {
        $this->tripId ??= $this->trips()->first()?->id;
    }

    private function trips()
    {
        return auth()->user()->driverProfile->trips()->with('route')
            ->whereNotIn('status', ['completed', 'cancelled'])->orderBy('departs_at')->get();
    }

    /** Scoped lookup: another driver's trip id resolves to nothing. */
    private function trip(): ?Trip
    {
        return $this->tripId ? auth()->user()->driverProfile->trips()->with('route.stations')->find($this->tripId) : null;
    }

    public function board(): void
    {
        $key = 'scan:'.auth()->id();

        if (RateLimiter::tooManyAttempts($key, 30)) {
            Notification::make()->title('Too many scans. Wait a minute.')->danger()->send();

            return;
        }

        RateLimiter::hit($key, 60);
        $this->validate(['code' => 'required|max:100', 'stationId' => 'required|integer'], [], ['stationId' => 'station']);
        $trip = $this->trip() ?? abort(403);

        Ui::run(fn () => app(BoardingService::class)->board($trip, $this->code, $this->stationId, auth()->user()), 'Boarded');
        $this->code = '';
    }

    public function alight(int $riderId): void
    {
        $this->validate(['stationId' => 'required|integer'], [], ['stationId' => 'station']);
        $trip = $this->trip() ?? abort(403);

        Ui::run(fn () => app(BoardingService::class)->alight($trip, $riderId, $this->stationId, auth()->user()), 'Alighted');
    }

    protected function getViewData(): array
    {
        $trip = $this->trip();

        return [
            'trips' => $this->trips(),
            'trip' => $trip,
            'bookings' => $trip
                ? $trip->bookings()->where('status', '!=', 'cancelled')->with('riders.boarding', 'riders.alighting', 'origin', 'destination')->get()
                : collect(),
        ];
    }
}
