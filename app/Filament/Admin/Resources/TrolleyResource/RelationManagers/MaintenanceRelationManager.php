<?php

namespace App\Filament\Admin\Resources\TrolleyResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class MaintenanceRelationManager extends RelationManager
{
    protected static string $relationship = 'maintenance';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('description')->required()->maxLength(255),
            Forms\Components\DatePicker::make('scheduled_on')->required(),
            Forms\Components\DatePicker::make('completed_on')->afterOrEqual('scheduled_on'),
            Forms\Components\TextInput::make('cost')->numeric()->prefix('₱')->minValue(0)->default(0)->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('description')
            ->columns([
                Tables\Columns\TextColumn::make('description'),
                Tables\Columns\TextColumn::make('scheduled_on')->date(),
                Tables\Columns\TextColumn::make('completed_on')->date()->placeholder('Pending'),
                Tables\Columns\TextColumn::make('cost')->money('PHP'),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()->visible(fn () => auth()->user()->isAdmin())])
            ->actions([Tables\Actions\EditAction::make()->visible(fn () => auth()->user()->isAdmin())]);
    }
}
