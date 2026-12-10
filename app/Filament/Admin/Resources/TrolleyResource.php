<?php

namespace App\Filament\Admin\Resources;

use App\Enums\TrolleyStatus;
use App\Filament\Admin\Resources\TrolleyResource\Pages;
use App\Filament\Admin\Resources\TrolleyResource\RelationManagers;
use App\Filament\Concerns\Ui;
use App\Models\DriverProfile;
use App\Models\Trolley;
use App\Support\Rules;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;

class TrolleyResource extends AdminResource
{
    protected static ?string $model = Trolley::class;

    protected static ?string $navigationGroup = 'Fleet';

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $modelLabel = 'skit';

    protected static ?string $recordTitleAttribute = 'code';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('fleet_number')->required()->maxLength(20)->unique(ignoreRecord: true),
            Forms\Components\TextInput::make('plate')->required()->regex(Rules::PLATE)->unique(ignoreRecord: true),
            Forms\Components\TextInput::make('model')->required()->maxLength(80),
            Forms\Components\TextInput::make('capacity')->required()->integer()->minValue(1)->maxValue(60)->inputMode('numeric'),
            Forms\Components\Select::make('status')->options(TrolleyStatus::class)->default('active')->required(),
            Forms\Components\Select::make('driver_id')->label('Assigned driver')
                ->relationship('driver', 'code')
                ->getOptionLabelFromRecordUsing(fn (DriverProfile $r) => "{$r->code} {$r->user->name}")
                ->preload()->searchable()->unique(ignoreRecord: true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')->label('ID')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('fleet_number')->searchable(),
                Tables\Columns\TextColumn::make('plate')->searchable(),
                Tables\Columns\TextColumn::make('model'),
                Tables\Columns\TextColumn::make('capacity')->numeric(),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\TextColumn::make('driver.user.name')->label('Driver')->placeholder('Unassigned'),
            ])
            ->filters([Tables\Filters\SelectFilter::make('status')->options(TrolleyStatus::class)])
            ->headerActions([Ui::exportAll('trolley')])
            ->actions([
                Ui::exportRow('trolley'),Tables\Actions\EditAction::make(), static::guardedDelete(['trips', 'maintenance'])]);
    }

    public static function getRelations(): array
    {
        return [RelationManagers\MaintenanceRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTrolley::route('/'),
            'create' => Pages\CreateTrolley::route('/create'),
            'edit' => Pages\EditTrolley::route('/{record}/edit'),
        ];
    }
}
