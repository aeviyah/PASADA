<?php

namespace App\Filament\Admin\Resources;

use App\Enums\TripStatus;
use App\Filament\Admin\Resources\TripResource\Pages;
use App\Filament\Admin\Resources\TripResource\RelationManagers;
use App\Filament\Concerns\Ui;
use App\Models\DriverProfile;
use App\Models\Trip;
use App\Services\TripService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;

class TripResource extends AdminResource
{
    protected static ?string $model = Trip::class;

    protected static ?string $navigationGroup = 'Operations';

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $recordTitleAttribute = 'reference';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('route_id')->relationship('route', 'name')->searchable()->preload()->required(),
            Forms\Components\Select::make('trolley_id')->label('Skit')->relationship('trolley', 'code')->searchable()->preload()->required(),
            Forms\Components\Select::make('driver_id')->relationship('driver', 'code')
                ->getOptionLabelFromRecordUsing(fn (DriverProfile $r) => "{$r->code} {$r->user->name}")
                ->searchable()->preload()->required(),
            Forms\Components\DateTimePicker::make('departs_at')->seconds(false)->required()->after('now'),
            Forms\Components\DateTimePicker::make('arrives_at')->seconds(false)->required()->after('departs_at'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with('route', 'trolley', 'driver.user'))
            ->defaultSort('departs_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('reference')->searchable(),
                Tables\Columns\TextColumn::make('route.name'),
                Tables\Columns\TextColumn::make('trolley.code')->label('Skit'),
                Tables\Columns\TextColumn::make('driver.user.name')->label('Driver'),
                Tables\Columns\TextColumn::make('departs_at')->dateTime('M d, g:i A')->sortable(),
                Tables\Columns\TextColumn::make('status')->badge(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options(TripStatus::class),
                Tables\Filters\SelectFilter::make('route_id')->label('Route')->relationship('route', 'name'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->visible(fn (Trip $record) => auth()->user()->isAdmin() && $record->status === TripStatus::Scheduled),
                Tables\Actions\Action::make('cancelTrip')->label('Cancel trip')->icon('heroicon-o-x-circle')
                    ->visible(fn (Trip $record) => auth()->user()->isAdmin() && in_array(TripStatus::Cancelled, app(TripService::class)->nextStatuses($record), true))
                    ->requiresConfirmation()
                    ->form([Forms\Components\TextInput::make('reason')->required()->maxLength(200)])
                    ->action(fn (Trip $record, array $data) => Ui::run(fn () => app(TripService::class)->transition($record, TripStatus::Cancelled, $data['reason']), 'Trip cancelled')),
                Ui::printGroup('manifest', label: 'Manifest'),
            ]);
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return false;
    }

    public static function getRelations(): array
    {
        return [RelationManagers\BookingsRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTrip::route('/'),
            'create' => Pages\CreateTrip::route('/create'),
            'edit' => Pages\EditTrip::route('/{record}/edit'),
        ];
    }
}
