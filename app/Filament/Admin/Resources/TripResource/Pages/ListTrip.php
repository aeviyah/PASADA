<?php

namespace App\Filament\Admin\Resources\TripResource\Pages;

use App\Filament\Admin\Resources\TripResource;
use App\Filament\Concerns\HasExportActions;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTrip extends ListRecords
{
    use HasExportActions;

    protected static string $resource = TripResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make(), $this->exportAction()];
    }

    protected function exportColumns(): array
    {
        return [
            'Trip' => fn ($r) => $r->reference,
            'Route' => fn ($r) => $r->route->name,
            'Skit' => fn ($r) => $r->trolley->code,
            'Driver' => fn ($r) => $r->driver->user->name,
            'Departs' => fn ($r) => $r->departs_at->format('Y-m-d H:i'),
            'Status' => fn ($r) => $r->status->getLabel(),
        ];
    }
}
