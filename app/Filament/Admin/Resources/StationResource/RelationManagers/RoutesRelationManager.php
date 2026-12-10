<?php

namespace App\Filament\Admin\Resources\StationResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class RoutesRelationManager extends RelationManager
{
    protected static string $relationship = 'routes';
    protected static ?string $title = 'Routes serving this station';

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
            Tables\Columns\TextColumn::make('name')->label('Route'), Tables\Columns\TextColumn::make('sequence_number')->label('Stop #'),
            Tables\Columns\TextColumn::make('minutes_from_start')->label('Min'), Tables\Columns\IconColumn::make('is_checkpoint')->boolean(),
        ])->headerActions([Tables\Actions\AttachAction::make()->preloadRecordSelect()->form(fn ($action) => [
            $action->getRecordSelect(), Forms\Components\TextInput::make('sequence_number')->numeric()->minValue(1)->required(),
            Forms\Components\TextInput::make('minutes_from_start')->numeric()->default(0), Forms\Components\Toggle::make('is_checkpoint')->default(true),
        ])])->actions([Tables\Actions\EditAction::make(), Tables\Actions\DetachAction::make()]);
    }
}
