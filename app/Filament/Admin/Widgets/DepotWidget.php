<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Trolley;
use Filament\Widgets\Widget;

class DepotWidget extends Widget
{
    protected static string $view = 'filament.widgets.depot';

    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    /** Duplicate of DepotControlRoom (which is cached); hidden so nothing repeats. */
    public static function canView(): bool
    {
        return false;
    }

    protected function getViewData(): array
    {
        return [
            'trolleys' => Trolley::with('liveAppearance', 'driver.user')
                ->withCount(['trips as trips_today' => fn ($q) => $q->whereDate('departs_at', today())])
                ->orderBy('code')->get(),
        ];
    }
}
