<?php

namespace App\Filament\Passenger\Resources;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Services\BookingService;
use App\Services\PaymentService;
use App\Support\PrintActions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use App\Filament\Concerns\Ui;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\ValidationException;

class MyBookingResource extends Resource
{
    protected static ?string $model = Booking::class;
    protected static ?string $slug = 'bookings';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'My Bookings';
    protected static ?string $navigationGroup = 'Travel';

    public static function canCreate(): bool { return false; }

    /** Passenger A can never open passenger B's booking. */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('passenger_id', auth()->user()->passengerProfile?->id ?? 0);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('reference')->searchable(), Tables\Columns\TextColumn::make('trip.route.name')->label('Route'),
            Tables\Columns\TextColumn::make('trip.departs_at')->dateTime('M d, h:i A'), Tables\Columns\TextColumn::make('quantity')->label('Riders'),
            Tables\Columns\TextColumn::make('total')->money('PHP'), Tables\Columns\TextColumn::make('status')->badge(),
        ])->modifyQueryUsing(fn ($query) => $query->with('trip.route'))->defaultSort('id', 'desc')->headerActions([Ui::exportAll('booking')])->actions([
            Ui::exportRow('booking', label: 'Export'),
            Tables\Actions\Action::make('pay')->label('Pay (demo)')->icon('heroicon-o-banknotes')->requiresConfirmation()->visible(fn ($record) => $record->status === BookingStatus::Pending)
                ->action(function ($record) {
                    try {
                        app(PaymentService::class)->record($record, 'online-demo');
                        Notification::make()->title('Paid. Your QR tickets are active.')->icon('heroicon-o-check-badge')->send();
                    } catch (ValidationException $e) {
                        Notification::make()->title(collect($e->errors())->flatten()->first())->danger()->send();
                    }
                }),
            Tables\Actions\Action::make('tickets')->label('View QR tickets')->icon('heroicon-o-qr-code')
                ->url(fn ($record) => url('/passenger/tickets?booking='.$record->id)),
            Tables\Actions\Action::make('cancel')->icon('heroicon-o-x-circle')->requiresConfirmation()->visible(fn ($record) => in_array($record->status, [BookingStatus::Pending, BookingStatus::Confirmed], true))
                ->form([Forms\Components\TextInput::make('reason')->required()->maxLength(200)])
                ->action(function ($record, array $data) {
                    try {
                        app(BookingService::class)->cancel($record, $data['reason']);
                        Notification::make()->title('Booking cancelled; QR tickets revoked')->send();
                    } catch (ValidationException $e) {
                        Notification::make()->title(collect($e->errors())->flatten()->first())->danger()->send();
                    }
                }),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => MyBookingResource\Pages\ListMyBookings::route('/')];
    }
}
