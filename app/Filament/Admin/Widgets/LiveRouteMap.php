<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Trip;
use App\Support\MapTripPresenter;
use Filament\Widgets\Widget;

class LiveRouteMap extends Widget
{
    protected static string $view = 'filament.widgets.live-route-map';
    protected static ?int $sort = 2;
    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return (bool) auth()->user()?->hasRole('admin');
    }

    protected function getViewData(): array
    {
        return ['mapTrips' => \Illuminate\Support\Facades\Cache::remember('admin.live-map', 30, function () {
            $trips = Trip::with(['route.stations'])
                ->whereIn('status', ['scheduled', 'ready', 'in_service', 'delayed'])
                ->orderBy('departs_at')->limit(30)->get();

            return MapTripPresenter::present($trips);
        })];
    }
}
