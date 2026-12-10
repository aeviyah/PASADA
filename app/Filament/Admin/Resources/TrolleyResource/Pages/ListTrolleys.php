<?php

namespace App\Filament\Admin\Resources\TrolleyResource\Pages;

use App\Filament\Admin\Resources\TrolleyResource;
use App\Support\HasExportActions;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTrolleys extends ListRecords
{
    use HasExportActions;

    protected static string $resource = TrolleyResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make(), $this->exportGroup()];
    }

    protected function exportTitle(): string
    {
        return 'Trolleys report';
    }

    protected function exportHeadings(): array
    {
        return TrolleyResource::exportHeadings();
    }

    protected function exportRow($record): array
    {
        return TrolleyResource::exportRow($record);
    }
}
