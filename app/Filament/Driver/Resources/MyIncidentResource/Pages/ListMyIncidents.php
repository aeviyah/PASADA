<?php

namespace App\Filament\Driver\Resources\MyIncidentResource\Pages;

use App\Filament\Driver\Resources\MyIncidentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMyIncidents extends ListRecords
{
    protected static string $resource = MyIncidentResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()->label('Report incident')];
    }
}
