<?php

namespace App\Filament\Admin\Resources\TripResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class BookingsRelationManager extends RelationManager
{
    protected static string $relationship = 'bookings';

    public function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('reference'),
            Tables\Columns\TextColumn::make('passenger.user.name')->label('Passenger'),
            Tables\Columns\TextColumn::make('quantity')->label('Riders'),
            Tables\Columns\TextColumn::make('status')->badge(),
        ]);
    }
}
