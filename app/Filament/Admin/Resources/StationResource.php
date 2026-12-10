<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\StationResource\Pages;
use App\Filament\Concerns\Ui;
use App\Models\Station;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;

class StationResource extends AdminResource
{
    protected static ?string $model = Station::class;

    protected static ?string $navigationGroup = 'Operations';

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->required()->maxLength(100)->unique(ignoreRecord: true),
            Forms\Components\TextInput::make('landmark')->maxLength(255),
            Forms\Components\TextInput::make('latitude')->numeric()->minValue(-90)->maxValue(90)->step('0.0000001')->helperText('GPS latitude for the dashboard map.'),
            Forms\Components\TextInput::make('longitude')->numeric()->minValue(-180)->maxValue(180)->step('0.0000001')->helperText('GPS longitude for the dashboard map.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('landmark')->placeholder('-'),
                Tables\Columns\TextColumn::make('latitude')->label('Latitude')->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('longitude')->label('Longitude')->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('routes.name')->badge()->label('Routes'),
            ])
            ->headerActions([Ui::exportAll('station')])
            ->actions([
                Ui::exportRow('station'),Tables\Actions\EditAction::make(), static::guardedDelete(['routes'])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStation::route('/'),
            'create' => Pages\CreateStation::route('/create'),
            'edit' => Pages\EditStation::route('/{record}/edit'),
        ];
    }
}
