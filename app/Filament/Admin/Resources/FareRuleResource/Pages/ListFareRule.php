<?php

namespace App\Filament\Admin\Resources\FareRuleResource\Pages;

use App\Filament\Admin\Resources\FareRuleResource;
use App\Filament\Concerns\HasExportActions;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFareRule extends ListRecords
{
    use HasExportActions;

    protected static string $resource = FareRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make(), $this->exportAction()];
    }

    protected function exportColumns(): array
    {
        return [
            'Route' => fn ($r) => $r->route->name,
            'Base fare' => fn ($r) => $r->base_fare,
            'Per extra station' => fn ($r) => $r->per_station,
        ];
    }
}
