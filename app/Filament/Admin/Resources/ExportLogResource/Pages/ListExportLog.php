<?php

namespace App\Filament\Admin\Resources\ExportLogResource\Pages;

use App\Filament\Admin\Resources\ExportLogResource;
use App\Filament\Concerns\HasExportActions;
use Filament\Resources\Pages\ListRecords;

class ListExportLog extends ListRecords
{
    use HasExportActions;

    protected static string $resource = ExportLogResource::class;

    protected function getHeaderActions(): array
    {
        return [$this->exportAction()];
    }

    protected function exportColumns(): array
    {
        return [
            'Time' => fn ($r) => $r->created_at->format('Y-m-d H:i'),
            'User' => fn ($r) => $r->user?->name,
            'Document' => fn ($r) => $r->title,
            'Format' => fn ($r) => $r->format,
        ];
    }
}
