<?php

namespace App\Filament\Driver\Pages;

use App\Enums\TripStatus;
use App\Filament\Concerns\TablePage;
use App\Filament\Concerns\Ui;
use App\Models\Trip;
use App\Services\TripService;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Tables;
use Filament\Tables\Table;

class MyTrips extends TablePage
{
    protected static ?string $slug = 'trips';

    /** Shadowed by the Resource with the same slug (the Resource owns the route); keep out of navigation. */
    protected static bool $shouldRegisterNavigation = false;

    public static function canAccess(): bool
    {
        return false;
    }

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    public function table(Table $table): Table
    {
        $actions = [];

        foreach ([TripStatus::Ready, TripStatus::InService, TripStatus::Delayed, TripStatus::Arrived, TripStatus::Completed] as $status) {
            $actions[] = Tables\Actions\Action::make('to_'.$status->value)
                ->label($status === TripStatus::InService ? 'Start' : $status->getLabel())
                ->icon($status->getIcon())
                ->button()->size('lg')
                ->visible(fn (Trip $record) => in_array($status, app(TripService::class)->nextStatuses($record), true))
                ->requiresConfirmation()
                ->form($status === TripStatus::Delayed ? [TextInput::make('note')->label('Reason')->required()->maxLength(200)] : [])
                ->action(fn (Trip $record, array $data) => Ui::run(fn () => app(TripService::class)->transition($record, $status, $data['note'] ?? null)));
        }

        $actions[] = Tables\Actions\Action::make('checkpoint')->icon('heroicon-o-map-pin')->button()->size('lg')
            ->visible(fn (Trip $record) => in_array($record->status, [TripStatus::InService, TripStatus::Delayed], true))
            ->form(fn (Trip $record) => [
                Select::make('station_id')->label('Station reached')->required()->options(
                    $record->route->stations()->wherePivot('sequence_number', '>', $record->current_sequence ?? 0)->pluck('stations.name', 'stations.id')
                ),
            ])
            ->action(fn (Trip $record, array $data) => Ui::run(fn () => app(TripService::class)->checkpoint($record, (int) $data['station_id'], auth()->id()), 'Checkpoint posted'));

        $actions[] = Tables\Actions\Action::make('manifest')->icon('heroicon-o-qr-code')
            ->url(fn (Trip $record) => Manifest::getUrl(['trip' => $record->id]));
        $actions[] = Ui::printGroup('manifest');

        return $table
            ->query(fn () => Trip::query()->with('route', 'trolley')->where('driver_id', auth()->user()->driverProfile->id))
            ->defaultSort('departs_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('reference')->searchable(),
                Tables\Columns\TextColumn::make('route.name'),
                Tables\Columns\TextColumn::make('trolley.code')->label('Skit'),
                Tables\Columns\TextColumn::make('departs_at')->dateTime('M d, g:i A'),
                Tables\Columns\TextColumn::make('status')->badge(),
            ])
            ->filters([Tables\Filters\SelectFilter::make('status')->options(TripStatus::class)])
            ->actions($actions);
    }
}
