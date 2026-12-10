<?php

namespace App\Filament\Driver\Resources\MyTripResource\Pages;

use App\Filament\Driver\Resources\MyTripResource;
use Filament\Resources\Pages\ListRecords;

class ListMyTrips extends ListRecords
{
    protected static string $resource = MyTripResource::class;
}
