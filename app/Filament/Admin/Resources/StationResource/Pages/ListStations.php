<?php

namespace App\Filament\Admin\Resources\StationResource\Pages;

use App\Filament\Admin\Resources\StationResource;
use App\Support\HasExportActions;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStations extends ListRecords
{
    use HasExportActions;

    protected static string $resource = StationResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make(), $this->exportGroup()];
    }

    protected function exportTitle(): string
    {
        return 'Stations report';
    }

    protected function exportHeadings(): array
    {
        return StationResource::exportHeadings();
    }

    protected function exportRow($record): array
    {
        return StationResource::exportRow($record);
    }
}
