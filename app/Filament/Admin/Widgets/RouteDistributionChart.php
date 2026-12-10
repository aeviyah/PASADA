<?php

namespace App\Filament\Admin\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class RouteDistributionChart extends ChartWidget
{
    protected static ?string $heading = 'Riders by route';
    protected static ?int $sort = 4;
    protected int|string|array $columnSpan = 1;
    protected static ?string $maxHeight = '280px';
    protected static ?string $pollingInterval = null;

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $rows = \Illuminate\Support\Facades\Cache::remember('chart.route-riders', 120, fn () => DB::table('bookings')->join('trips', 'trips.id', '=', 'bookings.trip_id')->join('routes', 'routes.id', '=', 'trips.route_id')
            ->where('bookings.status', '!=', 'cancelled')->selectRaw('routes.name n, SUM(bookings.quantity) q')->groupBy('routes.name')->get());

        return ['datasets' => [['data' => $rows->pluck('q')->map(fn ($v) => (int) $v)->all(), 'backgroundColor' => ['#3DA5C7', '#4FA36B', '#F2BA4B', '#E2674A', '#9A6B43']]], 'labels' => $rows->pluck('n')->all()];
    }
}
