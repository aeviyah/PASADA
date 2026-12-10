<?php

namespace App\Filament\Admin\Resources\DriverEarningResource\Pages;

use App\Filament\Admin\Resources\DriverEarningResource;
use App\Support\HasExportActions;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDriverEarnings extends ListRecords
{
    use HasExportActions;

    protected static string $resource = DriverEarningResource::class;

    protected function getHeaderActions(): array
    {
        return [$this->exportGroup()];
    }

    protected function exportTitle(): string
    {
        return 'DriverEarnings report';
    }

    protected function exportHeadings(): array
    {
        return DriverEarningResource::exportHeadings();
    }

    protected function exportRow($record): array
    {
        return DriverEarningResource::exportRow($record);
    }
}
