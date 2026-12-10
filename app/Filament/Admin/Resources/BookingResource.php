<?php

namespace App\Filament\Admin\Resources;

use App\Enums\BookingStatus;
use App\Filament\Admin\Resources\BookingResource\Pages;
use App\Filament\Concerns\Ui;
use App\Models\Booking;
use App\Services\BookingService;
use App\Services\PaymentService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;

class BookingResource extends AdminResource
{
    protected static ?string $model = Booking::class;

    protected static ?string $navigationGroup = 'Passengers';

    protected static ?string $navigationIcon = 'heroicon-o-ticket';

    protected static ?string $recordTitleAttribute = 'reference';

    public static function form(Form $form): Form
    {
        return $form->schema([

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with('passenger.user', 'trip'))
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('reference')->searchable(),
                Tables\Columns\TextColumn::make('passenger.user.name')->label('Passenger')->searchable(),
                Tables\Columns\TextColumn::make('trip.reference')->label('Trip')->searchable(),
                Tables\Columns\TextColumn::make('quantity')->label('Riders'),
                Tables\Columns\TextColumn::make('total')->money('PHP'),
                Tables\Columns\TextColumn::make('status')->badge(),
            ])
            ->filters([Tables\Filters\SelectFilter::make('status')->options(BookingStatus::class)])
            ->actions([
                Tables\Actions\Action::make('pay')->label('Record cash')->icon('heroicon-o-banknotes')
                    ->visible(fn (Booking $record) => auth()->user()->isAdmin() && $record->status === BookingStatus::Pending)
                    ->requiresConfirmation()
                    ->modalDescription(fn (Booking $record) => 'Receive PHP '.$record->total.' in cash?')
                    ->action(fn (Booking $record) => Ui::run(fn () => app(PaymentService::class)->recordCash($record, auth()->user()), 'Payment recorded')),
                Tables\Actions\Action::make('cancelBooking')->label('Cancel')->icon('heroicon-o-x-circle')
                    ->visible(fn (Booking $record) => auth()->user()->isAdmin() && in_array($record->status, [BookingStatus::Pending, BookingStatus::Confirmed], true))
                    ->requiresConfirmation()
                    ->form([Forms\Components\TextInput::make('reason')->required()->maxLength(200)])
                    ->action(fn (Booking $record, array $data) => Ui::run(fn () => app(BookingService::class)->cancel($record, $data['reason'], byStaff: true), 'Booking cancelled')),
                Ui::printGroup('receipt', fn (Booking $record) => $record->payment?->receipt?->id, 'Receipt', fn (Booking $record) => $record->payment !== null),
            ]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return false;
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return false;
    }

    public static function getGlobalSearchResultUrl(\Illuminate\Database\Eloquent\Model $record): string
    {
        return static::getUrl('index', ['tableSearch' => $record->reference]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBooking::route('/'),
        ];
    }
}
