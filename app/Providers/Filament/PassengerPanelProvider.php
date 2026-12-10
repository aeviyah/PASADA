<?php

namespace App\Providers\Filament;

use App\Filament\Passenger\Auth\Register;
use Filament\Panel;
use Filament\PanelProvider;

class PassengerPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        $panel = MonochromeTheme::apply($panel->id('passenger')->path('passenger'), 'PASADA')
            ->registration(Register::class)
            ->discoverResources(in: app_path('Filament/Passenger/Resources'), for: 'App\\Filament\\Passenger\\Resources')
            ->discoverPages(in: app_path('Filament/Passenger/Pages'), for: 'App\\Filament\\Passenger\\Pages');

        return config('pasada.email_verification') ? $panel->emailVerification() : $panel;
    }
}
