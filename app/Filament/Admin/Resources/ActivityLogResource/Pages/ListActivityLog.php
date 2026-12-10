<?php

namespace App\Filament\Admin\Resources\ActivityLogResource\Pages;

use App\Filament\Admin\Resources\ActivityLogResource;
use App\Filament\Concerns\HasExportActions;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListActivityLog extends ListRecords
{
    use HasExportActions;

    protected static string $resource = ActivityLogResource::class;

    protected function getHeaderActions(): array
    {
        return [$this->exportAction()];
    }

    protected function exportColumns(): array
    {
        return [
            'Date' => fn ($r) => $r->created_at->format('Y-m-d H:i'),
            'User' => fn ($r) => $r->user?->name,
            'Action' => fn ($r) => $r->action,
            'Entity' => fn ($r) => $r->entity,
            'Details' => fn ($r) => $r->details,
            'IP' => fn ($r) => $r->ip,
        ];
    }
}
