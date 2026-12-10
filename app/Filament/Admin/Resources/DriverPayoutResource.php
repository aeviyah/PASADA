<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Concerns\Ui;
use App\Models\DriverPayout;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class DriverPayoutResource extends AdminResource
{
    protected static ?string $model = DriverPayout::class;
    protected static ?string $navigationGroup = 'Finance';
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $modelLabel = 'driver payout';

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(
                fn (Builder $query) => $query
                    ->with('driver.user', 'processor')
                    ->withCount('items')
            )
            ->defaultSort('paid_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('Payout #')
                    ->sortable(),

                Tables\Columns\TextColumn::make('driver.user.name')
                    ->label('Driver')
                    ->searchable(),

                Tables\Columns\TextColumn::make('driver.code')
                    ->label('Driver ID'),

                Tables\Columns\TextColumn::make('total')
                    ->money('PHP'),

                Tables\Columns\TextColumn::make('items_count')
                    ->label('Trips paid'),

                Tables\Columns\TextColumn::make('processor.name')
                    ->label('Processed by'),

                Tables\Columns\TextColumn::make('paid_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\Filter::make('today')
                    ->query(
                        fn (Builder $query) => $query->whereDate('paid_at', today())
                    ),
            ])
            ->headerActions([Ui::exportAll('driver_payout')])
            ->actions([
                Ui::exportRow('driver_payout'),
                Ui::printGroup('payout'),
            ]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => DriverPayoutResource\Pages\ListDriverPayouts::route('/'),
        ];
    }
}
