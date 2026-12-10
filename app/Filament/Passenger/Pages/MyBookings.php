<?php

namespace App\Filament\Passenger\Pages;

use App\Enums\BookingStatus;
use App\Filament\Concerns\TablePage;
use App\Filament\Concerns\Ui;
use App\Models\Booking;
use App\Services\BookingService;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Tables;
use Filament\Tables\Table;

class MyBookings extends TablePage
{
    protected static ?string $slug = 'bookings';

    /** Shadowed by the Resource with the same slug (the Resource owns the route); keep out of navigation. */
    protected static bool $shouldRegisterNavigation = false;

    public static function canAccess(): bool
    {
        return false;
    }

    protected static ?string $navigationIcon = 'heroicon-o-ticket';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => Booking::query()->with('trip.route', 'origin', 'destination', 'payment.receipt', 'feedback')
                ->where('passenger_id', auth()->user()->passengerProfile->id))
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('reference')->searchable(),
                Tables\Columns\TextColumn::make('trip.route.name')->label('Route'),
                Tables\Columns\TextColumn::make('trip.departs_at')->dateTime('M d, g:i A')->label('Departs'),
                Tables\Columns\TextColumn::make('quantity')->label('Riders'),
                Tables\Columns\TextColumn::make('total')->money('PHP'),
                Tables\Columns\TextColumn::make('status')->badge(),
            ])
            ->filters([Tables\Filters\SelectFilter::make('status')->options(BookingStatus::class)])
            ->actions([
                Tables\Actions\Action::make('tickets')->icon('heroicon-o-qr-code')
                    ->url(fn (Booking $record) => Tickets::getUrl(['booking' => $record->id])),
                Tables\Actions\Action::make('cancelBooking')->label('Cancel')->icon('heroicon-o-x-circle')
                    ->visible(fn (Booking $record) => $record->status === BookingStatus::Pending)
                    ->requiresConfirmation()
                    ->action(fn (Booking $record) => Ui::run(fn () => app(BookingService::class)->cancel($record), 'Cancelled')),
                Tables\Actions\Action::make('rate')->icon('heroicon-o-star')
                    ->visible(fn (Booking $record) => $record->status === BookingStatus::Completed && ! $record->feedback)
                    ->form([
                        Select::make('rating')->options([5 => '5', 4 => '4', 3 => '3', 2 => '2', 1 => '1'])->required(),
                        Textarea::make('comment')->maxLength(500),
                    ])
                    ->action(fn (Booking $record, array $data) => Ui::run(fn () => $record->feedback()->firstOrCreate([], $data), 'Thank you')),
                Ui::printGroup('receipt', fn (Booking $record) => $record->payment?->receipt?->id, 'Receipt', fn (Booking $record) => $record->payment !== null),
            ]);
    }
}
