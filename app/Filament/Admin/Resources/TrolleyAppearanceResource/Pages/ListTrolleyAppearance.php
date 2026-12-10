<?php

namespace App\Filament\Admin\Resources\TrolleyAppearanceResource\Pages;

use App\Filament\Admin\Resources\TrolleyAppearanceResource;
use App\Filament\Concerns\HasExportActions;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTrolleyAppearance extends ListRecords
{
    use HasExportActions;

    protected static string $resource = TrolleyAppearanceResource::class;

    protected function getHeaderActions(): array
    {
        return [$this->exportAction()];
    }

    protected function exportColumns(): array
    {
        return [
            'Skit' => fn ($r) => $r->trolley->code,
            'Version' => fn ($r) => $r->version,
            'Status' => fn ($r) => $r->status->getLabel(),
            'Driver' => fn ($r) => $r->submitter->name,
        ];
    }
}
