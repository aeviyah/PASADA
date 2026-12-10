<?php

namespace App\Filament\Driver\Resources\MyIncidentResource\Pages;

use App\Filament\Driver\Resources\MyIncidentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMyIncident extends CreateRecord
{
    protected static string $resource = MyIncidentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['driver_id'] = auth()->user()->driverProfile?->id; // never trust the client
        $data['status'] = 'open';

        return $data;
    }
}
