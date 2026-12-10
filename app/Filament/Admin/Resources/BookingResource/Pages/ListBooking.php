<?php

namespace App\Filament\Admin\Resources\BookingResource\Pages;

use App\Filament\Admin\Resources\BookingResource;
use App\Filament\Concerns\HasExportActions;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBooking extends ListRecords
{
    use HasExportActions;

    protected static string $resource = BookingResource::class;

    protected function getHeaderActions(): array
    {
        return [$this->exportAction()];
    }

    protected function exportColumns(): array
    {
        return [
            'Booking' => fn ($r) => $r->reference,
            'Passenger' => fn ($r) => $r->passenger->user->name,
            'Trip' => fn ($r) => $r->trip->reference,
            'Riders' => fn ($r) => $r->quantity,
            'Total' => fn ($r) => $r->total,
            'Status' => fn ($r) => $r->status->getLabel(),
        ];
    }
}
