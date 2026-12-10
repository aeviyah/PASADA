<?php

namespace App\Filament\Admin\Resources\RouteResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class StationsRelationManager extends RelationManager
{
    protected static string $relationship = 'stations';
    protected static ?string $title = 'Stations (stop order)';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('sequence_number')->numeric()->minValue(1)->required(),
            Forms\Components\TextInput::make('minutes_from_start')->numeric()->minValue(0)->default(0),
            Forms\Components\Toggle::make('is_checkpoint')->default(true),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('sequence_number')->label('#')->sortable(), Tables\Columns\TextColumn::make('name')->label('Station'),
            Tables\Columns\TextColumn::make('minutes_from_start')->label('Minutes'), Tables\Columns\IconColumn::make('is_checkpoint')->boolean(),
        ])->defaultSort('sequence_number')->headerActions([Tables\Actions\AttachAction::make()->preloadRecordSelect()->form(fn ($action) => [
            $action->getRecordSelect(), Forms\Components\TextInput::make('sequence_number')->numeric()->minValue(1)->required(),
            Forms\Components\TextInput::make('minutes_from_start')->numeric()->default(0), Forms\Components\Toggle::make('is_checkpoint')->default(true),
        ])])->actions([Tables\Actions\EditAction::make(), Tables\Actions\DetachAction::make()]);
    }
}
