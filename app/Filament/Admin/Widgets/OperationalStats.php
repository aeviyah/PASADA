<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Booking;
use App\Models\BoardingRecord;
use App\Models\Payment;
use App\Models\Trip;
use App\Models\Trolley;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Cache;

class OperationalStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;
    protected ?string $heading = 'Operations today';
    protected static ?string $pollingInterval = '60s';

    protected function getStats(): array
    {
        $d = Cache::remember('admin.kpis', 60, fn () => [ // aggregate in SQL, cached 60 s
            'trips' => Trip::whereDate('departs_at', today())->count(),
            'active' => Trip::where('status', 'in_service')->count(),
            'riders' => BoardingRecord::whereDate('boarded_at', today())->count(),
            'bookings' => Booking::whereDate('created_at', today())->count(),
            'cash' => (float) Payment::whereDate('paid_at', today())->sum('amount'),
            'skits' => Trolley::where('status', 'active')->count(),
            'week' => (float) Payment::whereBetween('paid_at', [now()->subDays(7), now()])->sum('amount'),
            'spark' => collect(range(6, 0))->map(fn ($i) => (float) Payment::whereDate('paid_at', today()->subDays($i))->sum('amount'))->push((float) Payment::whereDate('paid_at', today())->sum('amount'))->all(),
        ]);

        return [
            Stat::make('Trips today', $d['trips'])->icon('heroicon-o-calendar-days')->description($d['active'].' in service')->descriptionIcon('heroicon-o-arrow-trending-up')->color('info')->url(route('filament.admin.resources.trips.index')),
            Stat::make('Riders boarded', $d['riders'])->icon('heroicon-o-users')->description($d['bookings'].' new bookings today')->color('warning')->url(route('filament.admin.resources.bookings.index')),
            Stat::make('Collections today', '₱'.number_format($d['cash'], 2))->icon('heroicon-o-banknotes')->description('₱'.number_format($d['week'], 2).' last 7 days')->descriptionIcon('heroicon-o-arrow-trending-up')->chart($d['spark'])->color('success')->url(route('filament.admin.resources.payments.index')),
            Stat::make('Active skits', $d['skits'])->icon('heroicon-o-truck')->url(route('filament.admin.resources.trolleys.index')),
        ];
    }
}
