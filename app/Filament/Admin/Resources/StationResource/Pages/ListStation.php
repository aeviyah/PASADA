<?php

namespace App\Filament\Admin\Resources\StationResource\Pages;

use App\Filament\Admin\Resources\StationResource;
use App\Filament\Concerns\HasExportActions;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStation extends ListRecords
{
    use HasExportActions;

    protected static string $resource = StationResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make(), $this->exportAction()];
    }

    protected function exportColumns(): array
    {
        return [
            'Station' => fn ($r) => $r->name,
            'Landmark' => fn ($r) => $r->landmark,
        ];
    }
}
