<?php

namespace App\Filament\Admin\Resources\DriverEarningResource\Pages;

use App\Filament\Admin\Resources\DriverEarningResource;
use App\Filament\Concerns\HasExportActions;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDriverEarning extends ListRecords
{
    use HasExportActions;

    protected static string $resource = DriverEarningResource::class;

    protected function getHeaderActions(): array
    {
        return [$this->exportAction()];
    }

    protected function exportColumns(): array
    {
        return [
            'Driver' => fn ($r) => $r->driver->user->name,
            'Trip' => fn ($r) => $r->trip->reference,
            'Amount' => fn ($r) => $r->amount,
            'Status' => fn ($r) => $r->status->getLabel(),
        ];
    }
}
