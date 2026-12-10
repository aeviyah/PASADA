<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Booking;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestBookings extends TableWidget
{
    protected static ?int $sort = 5;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(Booking::query()->with('passenger.user', 'trip.route')->latest()->limit(10))
            ->paginated(false)
            ->columns([
                Tables\Columns\TextColumn::make('reference'),
                Tables\Columns\TextColumn::make('passenger.user.name')->label('Passenger'),
                Tables\Columns\TextColumn::make('trip.route.name')->label('Route'),
                Tables\Columns\TextColumn::make('total')->money('PHP'),
                Tables\Columns\TextColumn::make('status')->badge(),
            ]);
    }
}
