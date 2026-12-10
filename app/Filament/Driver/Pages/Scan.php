<?php

namespace App\Filament\Driver\Pages;

use App\Models\Trip;
use App\Services\BoardingService;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Validation\ValidationException;

class Scan extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-qr-code';
    protected static ?string $navigationGroup = 'My Work';
    protected static ?string $title = 'Scan / Board / Alight';
    protected static string $view = 'filament.driver.scan';

    public ?int $tripId = null;
    public ?int $stationId = null;
    public string $token = '';

    public function getTrips()
    {
        return Trip::with('route')->where('driver_id', auth()->user()->driverProfile?->id ?? 0)
            ->whereIn('status', ['ready', 'in_service', 'delayed'])->orderBy('departs_at')->get();
    }

    public function getStations()
    {
        $trip = $this->tripId ? $this->getTrips()->firstWhere('id', $this->tripId) : null;
        return $trip?->route?->stations ?? collect();
    }

    public function process(string $mode): void
    {
        $this->validate([
            'tripId' => ['required', 'integer'],
            'stationId' => ['required', 'integer'],
            'token' => ['required', 'string', 'max:100'],
        ]);
        $trip = Trip::where('driver_id', auth()->user()->driverProfile?->id ?? 0)->findOrFail($this->tripId);
        $service = app(BoardingService::class);

        try {
            if ($mode === 'alight') {
                $ticket = $service->resolve($this->token);
                $service->alight($trip, $ticket->booking_passenger_id, $this->stationId, auth()->user());
            } else {
                $service->board($trip, $this->token, $this->stationId, auth()->user());
            }
            Notification::make()->title($mode === 'alight' ? 'Rider alighted' : 'Rider boarded')->icon('heroicon-o-check-circle')->success()->send();
            $this->token = '';
        } catch (\Throwable $e) {
            Notification::make()->title($e->getMessage())->icon('heroicon-o-x-circle')->danger()->persistent()->send();
        }
    }
}
