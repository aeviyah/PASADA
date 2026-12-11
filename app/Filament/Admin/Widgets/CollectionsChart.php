<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Payment;
use Filament\Widgets\ChartWidget;

class CollectionsChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 1;

    protected static ?string $maxHeight = '280px';

    protected static ?string $pollingInterval = null;

    protected static ?string $heading = 'Collections (PHP)';

    public ?string $filter = '14';

    protected function getFilters(): ?array
    {
        return ['7' => 'Last 7 days', '14' => 'Last 14 days', '30' => 'Last 30 days'];
    }

    protected function getData(): array
    {
        $days = (int) $this->filter;
        $totals = \Illuminate\Support\Facades\Cache::remember('chart.collections.'.$days, 120, fn () => Payment::query()
            ->selectRaw('DATE(paid_at) as day, SUM(amount) as total')
            ->where('paid_at', '>=', today()->subDays($days - 1))
            ->groupBy('day')
            ->pluck('total', 'day'));
        $dates = collect(range($days - 1, 0))->map(fn ($i) => today()->subDays($i));

        return [
            'datasets' => [[
                'label' => 'Collected',
                'data' => $dates->map(fn ($d) => (float) ($totals[$d->toDateString()] ?? 0))->all(),
                'borderColor' => '#416B98', 'fill' => true, 'tension' => .35,
                'backgroundColor' => 'rgba(65,107,152,.16)',
            ]],
            'labels' => $dates->map(fn ($d) => $d->format('M d'))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
