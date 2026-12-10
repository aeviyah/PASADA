<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Booking;
use Filament\Widgets\ChartWidget;

class RouteDistribution extends ChartWidget
{
    protected static ?int $sort = 4;

    /** Duplicate of another dashboard widget; hidden so the dashboard loads faster and nothing repeats. */
    public static function canView(): bool
    {
        return false;
    }

    protected static ?string $heading = 'Riders by route';

    protected function getData(): array
    {
        $rows = Booking::query()
            ->join('trips', 'trips.id', '=', 'bookings.trip_id')
            ->join('routes', 'routes.id', '=', 'trips.route_id')
            ->where('bookings.status', '!=', 'cancelled')
            ->selectRaw('routes.name as name, SUM(bookings.quantity) as riders')
            ->groupBy('routes.name')
            ->pluck('riders', 'name');

        return [
            'datasets' => [['data' => $rows->values()->map(fn ($v) => (int) $v)->all(), 'backgroundColor' => ['#E7E9EC', '#747A83', '#BEC3CA', '#26292E']]],
            'labels' => $rows->keys()->all(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
