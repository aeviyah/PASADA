<?php

namespace App\Filament\Passenger\Pages;

use App\Models\Announcement;
use Filament\Actions\Action;
use Filament\Pages\Page;
use App\Support\MapTripPresenter;

class Dashboard extends Page
{
    protected static ?string $slug = 'dashboard';

    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static ?int $navigationSort = -10;

    protected static string $view = 'filament.passenger.dashboard';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('book')->label('Book a ride')->url(fn () => AvailableTrips::getUrl()),
            Action::make('idcard')->label('My ID card')->color('gray')->url(route('print', ['idcard', auth()->id(), 'pdf']))->openUrlInNewTab(),
        ];
    }

    protected function getViewData(): array
    {
        $bookings = auth()->user()->passengerProfile->bookings();

        return [
            'active' => (clone $bookings)->whereIn('status', ['pending', 'confirmed'])->count(),
            'trips' => (clone $bookings)->where('status', 'completed')->count(),
            'announcement' => Announcement::where('is_published', true)->latest()->first(),
            'mapTrips' => MapTripPresenter::present((clone $bookings)->with(['trip.route.stations'])->whereIn('status', ['pending', 'confirmed'])->latest()->limit(12)->get()->pluck('trip')->filter()->unique('id')->values()),
        ];
    }
}
