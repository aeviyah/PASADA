<?php

namespace App\Filament\Passenger\Pages;

use App\Models\Trip;
use Filament\Pages\Page;

class Tracking extends Page
{
    protected static ?string $slug = 'tracking';

    protected static ?string $navigationIcon = 'heroicon-o-map';

    protected static string $view = 'filament.passenger.tracking';

    protected function getViewData(): array
    {
        $profile = auth()->user()->passengerProfile;

        return [
            'trips' => Trip::query()->with('route.stations', 'trackingUpdates')
                ->whereIn('status', ['scheduled', 'ready', 'in_service', 'delayed', 'arrived'])
                ->whereHas('bookings', fn ($q) => $q->where('passenger_id', $profile->id)->whereIn('status', ['pending', 'confirmed']))
                ->orderBy('departs_at')->get(),
        ];
    }
}
