<?php

namespace App\Filament\Driver\Pages;

use App\Filament\Concerns\TablePage;
use App\Models\DriverEarning;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Tables;
use Filament\Tables\Table;

class Earnings extends TablePage
{
    protected static ?string $slug = 'earnings';

    /** Shadowed by the Resource with the same slug (the Resource owns the route); keep out of navigation. */
    protected static bool $shouldRegisterNavigation = false;

    public static function canAccess(): bool
    {
        return false;
    }

    protected static ?string $navigationIcon = 'heroicon-o-wallet';

    protected function getHeaderActions(): array
    {
        $id = auth()->user()->driverProfile->id;

        return [
            ActionGroup::make(collect(['pdf' => 'PDF', 'docx' => 'Word', 'xlsx' => 'Excel'])->map(
                fn ($label, $format) => Action::make('statement_'.$format)->label($label)
                    ->url(route('print', ['earnings', $id, $format]))->openUrlInNewTab()
            )->values()->all())->label('Statement')->icon('heroicon-o-printer')->button(),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => DriverEarning::query()->with('trip')->where('driver_id', auth()->user()->driverProfile->id))
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('trip.reference')->label('Trip'),
                Tables\Columns\TextColumn::make('rule_snapshot.riders')->label('Riders'),
                Tables\Columns\TextColumn::make('amount')->money('PHP'),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\TextColumn::make('created_at')->date(),
            ]);
    }
}
