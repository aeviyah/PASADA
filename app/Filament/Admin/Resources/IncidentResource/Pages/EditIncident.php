<?php

namespace App\Filament\Admin\Resources\IncidentResource\Pages;

use App\Filament\Admin\Resources\IncidentResource;
use Filament\Resources\Pages\EditRecord;

class EditIncident extends EditRecord
{
    protected static string $resource = IncidentResource::class;

    protected function afterSave(): void
    {
        \App\Services\NotificationService::send($this->record->reporter, 'incident_status', 'Incident status: '.$this->record->status->getLabel());
    }
}
