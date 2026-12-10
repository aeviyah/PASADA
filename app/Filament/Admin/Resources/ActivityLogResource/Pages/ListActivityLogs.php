<?php

namespace App\Filament\Admin\Resources\ActivityLogResource\Pages;

use App\Filament\Admin\Resources\ActivityLogResource;
use App\Support\HasExportActions;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListActivityLogs extends ListRecords
{
    use HasExportActions;

    protected static string $resource = ActivityLogResource::class;

    protected function getHeaderActions(): array
    {
        return [$this->exportGroup()];
    }

    protected function exportTitle(): string
    {
        return 'ActivityLogs report';
    }

    protected function exportHeadings(): array
    {
        return ActivityLogResource::exportHeadings();
    }

    protected function exportRow($record): array
    {
        return ActivityLogResource::exportRow($record);
    }
}
