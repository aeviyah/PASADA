<?php

namespace App\Filament\Admin\Resources\TrolleyAppearanceResource\Pages;

use App\Filament\Admin\Resources\TrolleyAppearanceResource;
use App\Support\HasExportActions;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTrolleyAppearances extends ListRecords
{
    use HasExportActions;

    protected static string $resource = TrolleyAppearanceResource::class;

    protected function getHeaderActions(): array
    {
        return [$this->exportGroup()];
    }

    protected function exportTitle(): string
    {
        return 'TrolleyAppearances report';
    }

    protected function exportHeadings(): array
    {
        return TrolleyAppearanceResource::exportHeadings();
    }

    protected function exportRow($record): array
    {
        return TrolleyAppearanceResource::exportRow($record);
    }
}
