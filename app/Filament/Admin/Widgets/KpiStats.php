<?php

namespace App\Filament\Admin\Widgets;

use App\Models\BoardingRecord;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Trip;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Cache;

class KpiStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    /** Duplicate of another dashboard widget; hidden so the dashboard loads faster and nothing repeats. */
    public static function canView(): bool
    {
        return false;
    }

    protected function getStats(): array
    {
        $data = Cache::remember('pasada.kpi', 60, fn () => [
            'today' => (float) Payment::whereDate('paid_at', today())->sum('amount'),
            'yesterday' => (float) Payment::whereDate('paid_at', today()->subDay())->sum('amount'),
            'riders' => BoardingRecord::whereDate('boarded_at', today())->count(),
            'trips' => Trip::whereDate('departs_at', today())->count(),
            'pending' => Booking::where('status', 'pending')->count(),
        ]);

        $up = $data['today'] >= $data['yesterday'];

        return [
            Stat::make('Collected today', '₱'.number_format($data['today'], 2))
                ->description($up ? 'Up or level with yesterday' : 'Down from yesterday')
                ->descriptionIcon($up ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->url(route('filament.admin.resources.payments.index')),
            Stat::make('Riders boarded today', $data['riders'])->icon('heroicon-o-users'),
            Stat::make('Trips today', $data['trips'])->icon('heroicon-o-calendar')->url(route('filament.admin.resources.trips.index')),
            Stat::make('Unpaid bookings', $data['pending'])->icon('heroicon-o-clock')->url(route('filament.admin.resources.bookings.index')),
        ];
    }
}
