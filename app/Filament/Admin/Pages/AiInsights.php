<?php

namespace App\Filament\Admin\Pages;

use App\Services\InsightsService;
use App\Support\DocumentExporter;
use Filament\Pages\Page;

class AiInsights extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-light-bulb';
    protected static ?string $navigationGroup = 'Reports';
    protected static ?string $title = 'AI Insights';
    protected static string $view = 'filament.admin.ai-insights';

    /** @var array<int,string> */
    public array $findings = [];

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->hasAnyRole(['admin', 'auditor']);
    }

    public function mount(): void
    {
        $this->generate();
    }

    public function generate(): void
    {
        $this->findings = app(InsightsService::class)->summary();
    }

    public function export(string $format)
    {
        $findings = $this->findings ?: app(InsightsService::class)->summary();

        return DocumentExporter::download($format, [
            'title' => 'AI Insights report',
            'headings' => ['Finding'],
            'rows' => array_map(fn ($line) => [$line], $findings),
            'filename' => 'ai-insights-'.now()->format('Ymd'),
            'signatures' => ['Prepared by'],
        ]);
    }
}
