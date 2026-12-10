<?php

namespace App\Filament\Passenger\Pages;

use App\Filament\Concerns\TablePage;
use App\Filament\Concerns\Ui;
use App\Models\Trip;
use App\Services\BookingService;
use App\Services\FareService;
use App\Support\Rules;
use DomainException;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Get;
use Filament\Tables;
use Filament\Tables\Table;

class AvailableTrips extends TablePage
{
    protected static ?string $slug = 'trips';

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => Trip::query()->with('route', 'trolley')->where('status', 'scheduled')->where('departs_at', '>', now()))
            ->defaultSort('departs_at')
            ->columns([
                Tables\Columns\TextColumn::make('route.name')->searchable(),
                Tables\Columns\TextColumn::make('departs_at')->dateTime('M d, g:i A')->sortable(),
                Tables\Columns\TextColumn::make('trolley.code')->label('Skit'),
                Tables\Columns\TextColumn::make('seats')->label('Seats left')->state(fn (Trip $record) => $record->seatsLeft() ?: 'Full'),
            ])
            ->filters([Tables\Filters\SelectFilter::make('route_id')->label('Route')->relationship('route', 'name')])
            ->actions([
                Tables\Actions\Action::make('book')->button()->icon('heroicon-o-ticket')
                    ->disabled(fn (Trip $record) => $record->seatsLeft() === 0)
                    ->form(function (Trip $record) {
                        $stations = $record->route->stations()->get()->pluck('name', 'id');

                        return [
                            Select::make('origin')->options($stations)->required()->live(),
                            Select::make('destination')->options($stations)->required()->live()->different('origin'),
                            Repeater::make('riders')
                                ->schema([TextInput::make('name')->required()->maxLength(120)->regex(Rules::NAME)])
                                ->defaultItems(1)->minItems(1)
                                ->maxItems(max(1, min(BookingService::MAX_RIDERS, $record->seatsLeft())))
                                ->addActionLabel('Add rider')->live(),
                            Placeholder::make('fare')->content(function (Get $get) use ($record) {
                                if (! $get('origin') || ! $get('destination')) {
                                    return 'Choose your stations.';
                                }

                                try {
                                    $each = app(FareService::class)->quote($record->route, (int) $get('origin'), (int) $get('destination'));
                                } catch (DomainException $e) {
                                    return $e->getMessage();
                                }

                                $count = count($get('riders') ?? []);

                                return '₱'.number_format($each, 2).' x '.$count.' = ₱'.number_format($each * $count, 2);
                            }),
                        ];
                    })
                    ->action(function (Trip $record, array $data) {
                        $booked = Ui::run(fn () => app(BookingService::class)->book(
                            auth()->user()->passengerProfile,
                            $record->id,
                            (int) $data['origin'],
                            (int) $data['destination'],
                            array_column($data['riders'], 'name'),
                        ), 'Booked. Pay at the station to confirm.');

                        if ($booked) {
                            $this->redirect(\App\Filament\Passenger\Resources\MyBookingResource::getUrl());
                        }
                    }),
            ]);
    }
}
