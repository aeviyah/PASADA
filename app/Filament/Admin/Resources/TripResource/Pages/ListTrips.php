<?php

namespace App\Filament\Admin\Resources\TripResource\Pages;

use App\Filament\Admin\Resources\TripResource;
use App\Support\HasExportActions;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTrips extends ListRecords
{
    use HasExportActions;

    protected static string $resource = TripResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make(), $this->exportGroup()];
    }

    protected function exportTitle(): string
    {
        return 'Trips report';
    }

    protected function exportHeadings(): array
    {
        return TripResource::exportHeadings();
    }

    protected function exportRow($record): array
    {
        return TripResource::exportRow($record);
    }
}
