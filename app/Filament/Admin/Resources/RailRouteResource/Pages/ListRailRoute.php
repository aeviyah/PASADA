<?php

namespace App\Filament\Admin\Resources\RailRouteResource\Pages;

use App\Filament\Admin\Resources\RailRouteResource;
use App\Filament\Concerns\HasExportActions;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRailRoute extends ListRecords
{
    use HasExportActions;

    protected static string $resource = RailRouteResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make(), $this->exportAction()];
    }

    protected function exportColumns(): array
    {
        return [
            'Route' => fn ($r) => $r->name,
            'Stations' => fn ($r) => $r->stations()->count(),
            'Active' => fn ($r) => $r->is_active ? 'Yes' : 'No',
        ];
    }
}
