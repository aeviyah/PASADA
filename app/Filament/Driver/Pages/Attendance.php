<?php

namespace App\Filament\Driver\Pages;

use App\Filament\Concerns\TablePage;
use App\Filament\Concerns\Ui;
use App\Models\DriverAttendance;
use Filament\Actions\Action;
use Filament\Tables;
use Filament\Tables\Table;

class Attendance extends TablePage
{
    protected static ?string $slug = 'attendance';

    protected static ?string $title = 'My Attendance';

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    private function open(): ?DriverAttendance
    {
        return auth()->user()->driverProfile->attendances()->whereNull('time_out')->first();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('timeIn')->label('Time in')->size('xl')
                ->visible(fn () => ! $this->open())
                ->action(fn () => Ui::run(function () {
                    auth()->user()->driverProfile->attendances()->firstOrCreate(['time_out' => null], ['time_in' => now()]);
                }, 'Timed in')),
            Action::make('timeOut')->label('Time out')->size('xl')
                ->visible(fn () => (bool) $this->open())
                ->requiresConfirmation()
                ->action(fn () => Ui::run(fn () => $this->open()?->update(['time_out' => now()]), 'Timed out')),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => DriverAttendance::query()->where('driver_id', auth()->user()->driverProfile->id))
            ->defaultSort('time_in', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('time_in')->dateTime('M d, g:i A'),
                Tables\Columns\TextColumn::make('time_out')->dateTime('M d, g:i A')->placeholder('On duty'),
                Tables\Columns\TextColumn::make('hours')->state(fn (DriverAttendance $record) => number_format($record->hours(), 2)),
            ])
            ->headerActions([Ui::exportAll('driver_attendance')])
            ->actions([Ui::exportRow('driver_attendance')]);
    }
}
