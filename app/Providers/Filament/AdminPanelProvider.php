<?php

namespace App\Providers\Filament;

use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return MonochromeTheme::apply($panel->default()->id('admin')->path('admin'), 'PASADA')
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->navigationGroups(['Operations', 'Passengers', 'Finance', 'Fleet', 'Reports', 'System'])
            ->discoverResources(in: app_path('Filament/Admin/Resources'), for: 'App\\Filament\\Admin\\Resources')
            ->discoverWidgets(in: app_path('Filament/Admin/Widgets'), for: 'App\\Filament\\Admin\\Widgets')
            ->discoverPages(in: app_path('Filament/Admin/Pages'), for: 'App\\Filament\\Admin\\Pages')
            ->pages([Dashboard::class])
            ->widgets([
                \App\Filament\Admin\Widgets\OperationalStats::class,
                \App\Filament\Admin\Widgets\LiveRouteMap::class,
                \App\Filament\Admin\Widgets\CollectionsChart::class,
                \App\Filament\Admin\Widgets\RouteDistributionChart::class,
                \App\Filament\Admin\Widgets\LatestBookings::class,
            ]);
    }
}
