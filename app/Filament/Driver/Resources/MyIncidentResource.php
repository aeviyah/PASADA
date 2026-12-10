<?php

namespace App\Filament\Driver\Resources;

use App\Filament\Concerns\Ui;
use App\Models\Incident;
use App\Models\Trip;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MyIncidentResource extends Resource
{
    protected static ?string $model = Incident::class;
    protected static ?string $slug = 'incidents';
    protected static ?string $navigationIcon = 'heroicon-o-exclamation-triangle';
    protected static ?string $navigationLabel = 'Incidents';
    protected static ?string $navigationGroup = 'My Work';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('driver_id', auth()->user()->driverProfile?->id ?? 0);
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('trip_id')->label('Related trip')
                ->options(fn () => Trip::where('driver_id', auth()->user()->driverProfile?->id ?? 0)->latest('departs_at')->limit(30)->pluck('reference', 'id'))
                ->searchable()->preload(),
            Forms\Components\TextInput::make('title')->required()->maxLength(120),
            Forms\Components\Textarea::make('details')->required()->maxLength(3000)->columnSpanFull(),
            Forms\Components\FileUpload::make('evidence_path')->label('Evidence photo')->image()
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(2048)
                ->disk('local')->directory('private/incident-evidence')->visibility('private'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('created_at', 'desc')->columns([
            Tables\Columns\TextColumn::make('created_at')->dateTime(),
            Tables\Columns\TextColumn::make('trip.reference')->label('Trip'),
            Tables\Columns\TextColumn::make('title')->searchable(),
            Tables\Columns\TextColumn::make('status')->badge(),
            Tables\Columns\IconColumn::make('evidence_path')->boolean(),
        ])->headerActions([Ui::exportAll('incident')])->actions([Tables\Actions\ViewAction::make(), Ui::exportRow('incident')]);
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool { return false; }
    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool { return false; }

    public static function getPages(): array
    {
        return ['index' => MyIncidentResource\Pages\ListMyIncidents::route('/'), 'create' => MyIncidentResource\Pages\CreateMyIncident::route('/create')];
    }
}
