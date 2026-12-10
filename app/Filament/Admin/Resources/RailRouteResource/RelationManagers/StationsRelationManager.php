<?php

namespace App\Filament\Admin\Resources\RailRouteResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;

class StationsRelationManager extends RelationManager
{
    protected static string $relationship = 'stations';

    // Station::routes(), not the "railRoutes" name Filament would guess.
    protected static ?string $inverseRelationship = 'routes';

    public function form(Form $form): Form
    {
        return $form->schema($this->pivotFields());
    }

    private function pivotFields(): array
    {
        return [
            Forms\Components\TextInput::make('sequence_number')->integer()->minValue(1)->required()
                ->rule(fn ($record) => function (string $attribute, $value, \Closure $fail) use ($record) {
                    $taken = DB::table('route_stations')
                        ->where('route_id', $this->getOwnerRecord()->getKey())
                        ->where('sequence_number', $value)
                        ->when($record, fn ($q) => $q->where('station_id', '!=', $record->getKey()))
                        ->exists();

                    if ($taken) {
                        $fail('That sequence number is already used on this route.');
                    }
                }),
            Forms\Components\TextInput::make('minutes_from_start')->integer()->minValue(0)->default(0)->required(),
            Forms\Components\Toggle::make('is_checkpoint')->default(true),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\TextColumn::make('sequence_number')->label('#'),
                Tables\Columns\TextColumn::make('name'),
                Tables\Columns\TextColumn::make('minutes_from_start')->label('Minutes'),
                Tables\Columns\IconColumn::make('is_checkpoint')->boolean(),
            ])
            ->headerActions([
                Tables\Actions\AttachAction::make()
                    ->visible(fn () => auth()->user()->isAdmin())
                    ->preloadRecordSelect()
                    ->form(fn (Tables\Actions\AttachAction $action) => [$action->getRecordSelect(), ...$this->pivotFields()]),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->visible(fn () => auth()->user()->isAdmin()),
                Tables\Actions\DetachAction::make()->visible(fn () => auth()->user()->isAdmin()),
            ]);
    }
}
