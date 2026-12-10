<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\FareRuleResource\Pages;
use App\Filament\Concerns\Ui;
use App\Models\FareRule;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;

class FareRuleResource extends AdminResource
{
    protected static ?string $model = FareRule::class;

    protected static ?string $navigationGroup = 'Finance';

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('route_id')->relationship('route', 'name')->searchable()->preload()->required()->unique(ignoreRecord: true),
            Forms\Components\TextInput::make('base_fare')->numeric()->prefix('₱')->required()->minValue(0)->maxValue(99999)->step(0.01),
            Forms\Components\TextInput::make('per_station')->numeric()->prefix('₱')->required()->minValue(0)->maxValue(99999)->step(0.01),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('route.name')->searchable(),
                Tables\Columns\TextColumn::make('base_fare')->money('PHP'),
                Tables\Columns\TextColumn::make('per_station')->money('PHP'),
            ])
            ->actions([Tables\Actions\EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFareRule::route('/'),
            'create' => Pages\CreateFareRule::route('/create'),
            'edit' => Pages\EditFareRule::route('/{record}/edit'),
        ];
    }
}
