<?php

namespace App\Filament\Admin\Resources\IncidentResource\Pages;

use App\Filament\Admin\Resources\IncidentResource;
use App\Filament\Concerns\HasExportActions;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListIncident extends ListRecords
{
    use HasExportActions;

    protected static string $resource = IncidentResource::class;

    protected function getHeaderActions(): array
    {
        return [$this->exportAction()];
    }

    protected function exportColumns(): array
    {
        return [
            'Date' => fn ($r) => $r->created_at->format('Y-m-d'),
            'Driver' => fn ($r) => $r->driver->user->name,
            'Title' => fn ($r) => $r->title,
            'Details' => fn ($r) => $r->details,
            'Status' => fn ($r) => $r->status->getLabel(),
        ];
    }
}
