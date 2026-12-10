<?php

namespace App\Providers\Filament;

use Filament\Panel;
use Filament\PanelProvider;

class DriverPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return MonochromeTheme::apply($panel->id('driver')->path('driver'), 'PASADA Driver')
            ->discoverResources(in: app_path('Filament/Driver/Resources'), for: 'App\\Filament\\Driver\\Resources')
            ->discoverPages(in: app_path('Filament/Driver/Pages'), for: 'App\\Filament\\Driver\\Pages');
    }
}
