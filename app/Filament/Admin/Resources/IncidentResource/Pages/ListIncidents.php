<?php

namespace App\Filament\Admin\Resources\IncidentResource\Pages;

use App\Filament\Admin\Resources\IncidentResource;
use App\Support\HasExportActions;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListIncidents extends ListRecords
{
    use HasExportActions;

    protected static string $resource = IncidentResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make(), $this->exportGroup()];
    }

    protected function exportTitle(): string
    {
        return 'Incidents report';
    }

    protected function exportHeadings(): array
    {
        return IncidentResource::exportHeadings();
    }

    protected function exportRow($record): array
    {
        return IncidentResource::exportRow($record);
    }
}
