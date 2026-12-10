<?php

namespace App\Filament\Passenger\Resources\MyBookingResource\Pages;

use App\Filament\Passenger\Resources\MyBookingResource;
use Filament\Resources\Pages\ListRecords;

class ListMyBookings extends ListRecords
{
    protected static string $resource = MyBookingResource::class;
}
