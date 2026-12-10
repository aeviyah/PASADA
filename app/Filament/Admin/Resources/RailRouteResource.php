<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\RailRouteResource\Pages;
use App\Filament\Admin\Resources\RailRouteResource\RelationManagers;
use App\Filament\Concerns\Ui;
use App\Models\RailRoute;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;

class RailRouteResource extends AdminResource
{
    protected static ?string $model = RailRoute::class;

    protected static ?string $navigationGroup = 'Operations';

    protected static ?string $navigationIcon = 'heroicon-o-map';

    protected static ?string $modelLabel = 'route';

    protected static ?string $slug = 'routes';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->required()->maxLength(100)->unique(ignoreRecord: true),
            Forms\Components\Toggle::make('is_active')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('stations_count')->counts('stations')->label('Stations'),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
            ])
            ->headerActions([Ui::exportAll('route')])
            ->actions([
                Ui::exportRow('route'),Tables\Actions\EditAction::make(), static::guardedDelete(['trips', 'fareRule'])]);
    }

    public static function getRelations(): array
    {
        return [RelationManagers\StationsRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRailRoute::route('/'),
            'create' => Pages\CreateRailRoute::route('/create'),
            'edit' => Pages\EditRailRoute::route('/{record}/edit'),
        ];
    }
}
