<?php

namespace App\Filament\Admin\Resources;

use App\Enums\EarningStatus;
use App\Filament\Admin\Resources\DriverEarningResource\Pages;
use App\Filament\Concerns\Ui;
use App\Models\DriverEarning;
use App\Services\EarningsService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;

class DriverEarningResource extends AdminResource
{
    protected static ?string $model = DriverEarning::class;

    protected static ?string $navigationGroup = 'Finance';

    protected static ?string $navigationIcon = 'heroicon-o-wallet';

    protected static ?string $modelLabel = 'driver earning';

    public static function form(Form $form): Form
    {
        return $form->schema([

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with('driver.user', 'trip'))
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('driver.user.name')->label('Driver')->searchable(),
                Tables\Columns\TextColumn::make('trip.reference')->label('Trip')->searchable(),
                Tables\Columns\TextColumn::make('amount')->money('PHP'),
                Tables\Columns\TextColumn::make('status')->badge(),
            ])
            ->filters([Tables\Filters\SelectFilter::make('status')->options(EarningStatus::class)])
            ->actions([
                Tables\Actions\Action::make('payout')->label('Pay all unpaid')->icon('heroicon-o-banknotes')
                    ->visible(fn (DriverEarning $record) => auth()->user()->isAdmin() && $record->status === EarningStatus::Pending)
                    ->requiresConfirmation()
                    ->modalDescription('Pays every unpaid earning of this driver.')
                    ->action(fn (DriverEarning $record) => Ui::run(fn () => app(EarningsService::class)->payout($record->driver, auth()->user()), 'Payout processed')),
                Ui::printGroup('payout', fn (DriverEarning $record) => $record->payoutItem?->driver_payout_id, 'Payout slip', fn (DriverEarning $record) => $record->payoutItem !== null),
                Ui::printGroup('earnings', fn (DriverEarning $record) => $record->driver_id, 'Statement'),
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDriverEarning::route('/'),
        ];
    }
}
