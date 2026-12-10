<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Trolley;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Cache;

/** Rail Depot Control Room: admin-only, cached 60 s, eager loaded. */
class DepotControlRoom extends Widget
{
    protected static string $view = 'filament.admin.depot';
    protected static ?int $sort = 0;
    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return (bool) auth()->user()?->hasRole('admin');
    }

    protected function getViewData(): array
    {
        return ['skits' => Cache::remember('depot.skits', 60, fn () => Trolley::with(['driver.user'])
            ->withCount(['trips as trips_today' => fn ($q) => $q->whereDate('departs_at', today())])->orderBy('code')->get())];
    }
}
