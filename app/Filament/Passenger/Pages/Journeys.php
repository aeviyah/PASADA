<?php

namespace App\Filament\Passenger\Pages;

use App\Filament\Concerns\TablePage;
use App\Filament\Concerns\Ui;
use App\Models\BookingPassenger;
use Filament\Tables;
use Filament\Tables\Table;

class Journeys extends TablePage
{
    protected static ?string $slug = 'journeys';

    protected static ?string $title = 'Journey history';

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => BookingPassenger::query()
                ->with('booking.trip.route', 'boarding.station', 'alighting.station')
                ->whereHas('boarding')
                ->whereHas('booking', fn ($q) => $q->where('passenger_id', auth()->user()->passengerProfile->id)))
            ->defaultSort('id', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('rider_name')->label('Rider'),
                Tables\Columns\TextColumn::make('booking.trip.route.name')->label('Route'),
                Tables\Columns\TextColumn::make('boarding.station.name')->label('Boarded at'),
                Tables\Columns\TextColumn::make('boarding.boarded_at')->dateTime('M d, g:i A')->label('Boarded'),
                Tables\Columns\TextColumn::make('alighting.station.name')->label('Alighted at')->placeholder('-'),
                Tables\Columns\TextColumn::make('alighting.alighted_at')->dateTime('g:i A')->label('Alighted')->placeholder('-'),
            ])
            ->headerActions([Ui::exportAll('journey')])
            ->actions([Ui::exportRow('journey')]);
    }
}
