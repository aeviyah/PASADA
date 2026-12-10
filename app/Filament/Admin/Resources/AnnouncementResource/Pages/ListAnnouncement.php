<?php

namespace App\Filament\Admin\Resources\AnnouncementResource\Pages;

use App\Filament\Admin\Resources\AnnouncementResource;
use App\Filament\Concerns\HasExportActions;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAnnouncement extends ListRecords
{
    use HasExportActions;

    protected static string $resource = AnnouncementResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make(), $this->exportAction()];
    }

    protected function exportColumns(): array
    {
        return [
            'Title' => fn ($r) => $r->title,
            'Body' => fn ($r) => $r->body,
            'Published' => fn ($r) => $r->is_published ? 'Yes' : 'No',
        ];
    }
}
