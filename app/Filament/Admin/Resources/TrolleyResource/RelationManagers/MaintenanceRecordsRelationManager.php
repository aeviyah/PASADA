<?php

namespace App\Filament\Admin\Resources\TrolleyResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class MaintenanceRecordsRelationManager extends RelationManager
{
    protected static string $relationship = 'maintenanceRecords';
    protected static ?string $title = 'Maintenance';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('description')->required()->maxLength(255),
            Forms\Components\DatePicker::make('scheduled_for')->required(),
            Forms\Components\DateTimePicker::make('completed_at'),
            Forms\Components\TextInput::make('cost')->numeric()->prefix('₱')->minValue(0)->default(0),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('description'), Tables\Columns\TextColumn::make('scheduled_for')->date(),
            Tables\Columns\TextColumn::make('completed_at')->dateTime()->placeholder('Pending'), Tables\Columns\TextColumn::make('cost')->money('PHP'),
        ])->headerActions([Tables\Actions\CreateAction::make()])->actions([Tables\Actions\EditAction::make()]);
    }
}
