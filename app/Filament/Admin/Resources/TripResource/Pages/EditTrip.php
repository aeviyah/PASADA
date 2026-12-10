<?php

namespace App\Filament\Admin\Resources\TripResource\Pages;

use App\Filament\Admin\Resources\TripResource;
use App\Services\TripService;
use DomainException;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditTrip extends EditRecord
{
    protected static string $resource = TripResource::class;

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        try {
            return app(TripService::class)->schedule($data, $record);
        } catch (DomainException $e) {
            Notification::make()->title($e->getMessage())->danger()->send();
            $this->halt();
        }
    }
}
