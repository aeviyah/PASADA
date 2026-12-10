<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\PaymentResource\Pages;
use App\Filament\Concerns\Ui;
use App\Models\Payment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;

class PaymentResource extends AdminResource
{
    protected static ?string $model = Payment::class;

    protected static ?string $navigationGroup = 'Finance';

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    public static function form(Form $form): Form
    {
        return $form->schema([

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with('receipt', 'booking', 'receiver'))
            ->defaultSort('paid_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('receipt.reference')->label('Receipt')->searchable(),
                Tables\Columns\TextColumn::make('booking.reference')->label('Booking')->searchable(),
                Tables\Columns\TextColumn::make('amount')->money('PHP'),
                Tables\Columns\TextColumn::make('paid_at')->dateTime('M d, g:i A')->sortable(),
                Tables\Columns\TextColumn::make('receiver.name')->label('Received by'),
            ])
            ->filters([Tables\Filters\Filter::make('today')->query(fn ($query) => $query->whereDate('paid_at', today()))])
            ->actions([Ui::printGroup('receipt', fn (Payment $record) => $record->receipt->id)]);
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPayment::route('/'),
        ];
    }
}
