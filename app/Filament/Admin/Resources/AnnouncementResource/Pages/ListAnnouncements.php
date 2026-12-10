<?php

namespace App\Filament\Admin\Resources\AnnouncementResource\Pages;

use App\Filament\Admin\Resources\AnnouncementResource;
use App\Support\HasExportActions;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAnnouncements extends ListRecords
{
    use HasExportActions;

    protected static string $resource = AnnouncementResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make(), $this->exportGroup()];
    }

    protected function exportTitle(): string
    {
        return 'Announcements report';
    }

    protected function exportHeadings(): array
    {
        return AnnouncementResource::exportHeadings();
    }

    protected function exportRow($record): array
    {
        return AnnouncementResource::exportRow($record);
    }
}
