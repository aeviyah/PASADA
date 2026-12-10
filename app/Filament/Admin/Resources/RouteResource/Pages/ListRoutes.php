<?php

namespace App\Filament\Admin\Resources\RouteResource\Pages;

use App\Filament\Admin\Resources\RouteResource;
use App\Support\HasExportActions;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRoutes extends ListRecords
{
    use HasExportActions;

    protected static string $resource = RouteResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make(), $this->exportGroup()];
    }

    protected function exportTitle(): string
    {
        return 'Routes report';
    }

    protected function exportHeadings(): array
    {
        return RouteResource::exportHeadings();
    }

    protected function exportRow($record): array
    {
        return RouteResource::exportRow($record);
    }
}
