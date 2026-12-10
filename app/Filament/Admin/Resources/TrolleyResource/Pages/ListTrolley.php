<?php

namespace App\Filament\Admin\Resources\TrolleyResource\Pages;

use App\Filament\Admin\Resources\TrolleyResource;
use App\Filament\Concerns\HasExportActions;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTrolley extends ListRecords
{
    use HasExportActions;

    protected static string $resource = TrolleyResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make(), $this->exportAction()];
    }

    protected function exportColumns(): array
    {
        return [
            'ID' => fn ($r) => $r->code,
            'Fleet no.' => fn ($r) => $r->fleet_number,
            'Plate' => fn ($r) => $r->plate,
            'Model' => fn ($r) => $r->model,
            'Capacity' => fn ($r) => $r->capacity,
            'Status' => fn ($r) => $r->status->getLabel(),
        ];
    }
}
