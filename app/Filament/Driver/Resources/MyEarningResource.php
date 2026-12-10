<?php

namespace App\Filament\Driver\Resources;

use App\Models\DriverEarning;
use Filament\Resources\Resource;
use App\Filament\Concerns\Ui;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MyEarningResource extends Resource
{
    protected static ?string $model = DriverEarning::class;
    protected static ?string $slug = 'earnings';
    protected static ?string $navigationIcon = 'heroicon-o-wallet';
    protected static ?string $navigationLabel = 'Earnings';
    protected static ?string $navigationGroup = 'My Work';

    public static function canCreate(): bool { return false; }
    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool { return false; }
    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool { return false; }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('driver_id', auth()->user()->driverProfile?->id ?? 0);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('trip.reference')->label('Trip')->searchable(),
            Tables\Columns\TextColumn::make('rule_snapshot.riders')->label('Riders boarded'),
            Tables\Columns\TextColumn::make('amount')->money('PHP')->summarize(Tables\Columns\Summarizers\Sum::make()->money('PHP')),
            Tables\Columns\TextColumn::make('status')->badge(),
            Tables\Columns\TextColumn::make('created_at')->date(),
        ])->modifyQueryUsing(fn ($query) => $query->with('trip'))->defaultSort('id', 'desc')->headerActions([Ui::exportAll('driver_earning')])->actions([
            Ui::exportRow('driver_earning'),
            Ui::printGroup('earnings', fn (DriverEarning $record) => $record->driver_id, 'Statement'),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => MyEarningResource\Pages\ListMyEarnings::route('/')];
    }
}
