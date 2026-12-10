<?php

namespace App\Filament\Admin\Resources\BookingResource\Pages;

use App\Filament\Admin\Resources\BookingResource;
use App\Support\HasExportActions;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBookings extends ListRecords
{
    use HasExportActions;

    protected static string $resource = BookingResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make(), $this->exportGroup()];
    }

    protected function exportTitle(): string
    {
        return 'Bookings report';
    }

    protected function exportHeadings(): array
    {
        return BookingResource::exportHeadings();
    }

    protected function exportRow($record): array
    {
        return BookingResource::exportRow($record);
    }
}
