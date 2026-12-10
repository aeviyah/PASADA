<?php

namespace App\Filament\Driver\Resources;

use App\Enums\TripStatus;
use App\Models\Trip;
use App\Services\TripService;
use App\Filament\Concerns\Ui;
use App\Support\PrintActions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\ValidationException;

class MyTripResource extends Resource
{
    protected static ?string $model = Trip::class;
    protected static ?string $slug = 'trips';
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationLabel = 'My Trips';
    protected static ?string $navigationGroup = 'My Work';

    public static function canCreate(): bool { return false; }

    /** Every query is scoped to the logged-in driver. */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('driver_id', auth()->user()->driverProfile?->id ?? 0);
    }

    private static function act(string $label, string $icon, TripStatus $to, array $visibleFrom, bool $delay = false): Tables\Actions\Action
    {
        $a = Tables\Actions\Action::make('to_'.$to->value)->label($label)->icon($icon)->size('lg')->requiresConfirmation()
            ->visible(fn (Trip $r) => in_array($r->status, $visibleFrom, true));
        if ($delay) {
            $a->form([Forms\Components\TextInput::make('reason')->label('Reason for delay')->required()->maxLength(200)]);
        }

        return $a->action(function (Trip $r, array $data = []) use ($to) {
            try {
                app(TripService::class)->transition($r, $to, $data['reason'] ?? null);
                Notification::make()->title('Trip is now '.$to->getLabel())->icon($to->getIcon())->success()->send();
            } catch (\Throwable $e) {
                Notification::make()->title($e->getMessage())->danger()->persistent()->send();
            }
        });
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('reference')->searchable(), Tables\Columns\TextColumn::make('route.name'),
            Tables\Columns\TextColumn::make('departs_at')->dateTime('M d, h:i A')->sortable(), Tables\Columns\TextColumn::make('status')->badge(),
        ])->modifyQueryUsing(fn ($query) => $query->with('route'))->defaultSort('departs_at', 'desc')->headerActions([Ui::exportAll('trip')])->actions([
            static::act('Ready', 'heroicon-o-check-circle', TripStatus::Ready, [TripStatus::Scheduled, TripStatus::Delayed]),
            static::act('Start', 'heroicon-o-play', TripStatus::InService, [TripStatus::Ready, TripStatus::Delayed]),
            static::act('Delay', 'heroicon-o-clock', TripStatus::Delayed, [TripStatus::Scheduled, TripStatus::Ready, TripStatus::InService], true),
            Tables\Actions\Action::make('checkpoint')->label('Checkpoint')->icon('heroicon-o-map-pin')->size('lg')
                ->visible(fn (Trip $r) => $r->status === TripStatus::InService)
                ->form(fn (Trip $r) => [Forms\Components\Select::make('station_id')->label('Station reached')->options($r->route->stations->pluck('name', 'id'))->required()])
                ->action(function (Trip $r, array $d) {
                    try {
                        app(TripService::class)->checkpoint($r, (int) $d['station_id'], auth()->id());
                        Notification::make()->title('Checkpoint posted')->icon('heroicon-o-map-pin')->send();
                    } catch (\Throwable $e) {
                        Notification::make()->title($e->getMessage())->danger()->persistent()->send();
                    }
                }),
            static::act('Arrive', 'heroicon-o-flag', TripStatus::Arrived, [TripStatus::InService]),
            static::act('Complete', 'heroicon-o-check-badge', TripStatus::Completed, [TripStatus::Arrived]),
            Ui::printGroup('manifest', label: 'Manifest'),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => MyTripResource\Pages\ListMyTrips::route('/')];
    }
}
