<?php

namespace App\Filament\Admin\Resources\UserResource\Pages;

use App\Filament\Admin\Resources\UserResource;
use App\Support\HasExportActions;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    use HasExportActions;

    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make(), $this->exportGroup()];
    }

    protected function exportTitle(): string
    {
        return 'Users report';
    }

    protected function exportHeadings(): array
    {
        return UserResource::exportHeadings();
    }

    protected function exportRow($record): array
    {
        return UserResource::exportRow($record);
    }
}
