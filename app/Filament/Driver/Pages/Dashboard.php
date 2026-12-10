<?php

namespace App\Filament\Driver\Pages;

use Filament\Actions\Action;
use Filament\Pages\Page;
use App\Support\MapTripPresenter;

class Dashboard extends Page
{
    protected static ?string $slug = 'dashboard';

    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static ?int $navigationSort = -10;

    protected static string $view = 'filament.driver.dashboard';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('offline')->label('Offline mode')->icon('heroicon-o-signal-slash')
                ->url(route('driver.offline')),
            Action::make('idcard')->label('My ID card')->icon('heroicon-o-identification')
                ->url(route('print', ['idcard', auth()->id(), 'pdf']))->openUrlInNewTab(),
            Action::make('twoFactor')->label('Set up 2FA')->icon('heroicon-o-lock-closed')
                ->visible(! auth()->user()->two_factor_confirmed_at)
                ->url(route('two-factor.show')),
        ];
    }

    protected function getViewData(): array
    {
        $driver = auth()->user()->driverProfile;

        return [
            'next' => $driver->trips()->with('route', 'trolley')->whereNotIn('status', ['completed', 'cancelled'])->orderBy('departs_at')->first(),
            'today' => $driver->trips()->whereDate('departs_at', today())->count(),
            'completed' => $driver->trips()->where('status', 'completed')->count(),
            'unpaid' => (float) $driver->earnings()->where('status', 'pending')->sum('amount'),
            'mapTrips' => MapTripPresenter::present($driver->trips()->with(['route.stations'])->whereIn('status', ['scheduled', 'ready', 'in_service', 'delayed'])->orderBy('departs_at')->limit(12)->get()),
        ];
    }
}
