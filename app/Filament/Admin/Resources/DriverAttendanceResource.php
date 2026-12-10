<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Concerns\Ui;
use App\Models\DriverAttendance;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class DriverAttendanceResource extends AdminResource
{
    protected static ?string $model = DriverAttendance::class;
    protected static ?string $navigationGroup = 'Operations';
    protected static ?string $navigationIcon = 'heroicon-o-clock';
    protected static ?string $modelLabel = 'driver attendance';

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('driver.user'))
            ->defaultSort('time_in', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('#')
                    ->sortable(),

                Tables\Columns\TextColumn::make('driver.user.name')
                    ->label('Driver')
                    ->searchable(),

                Tables\Columns\TextColumn::make('driver.code')
                    ->label('Driver ID'),

                Tables\Columns\TextColumn::make('time_in')
                    ->label('Time in')
                    ->dateTime()
                    ->sortable(),

                Tables\Columns\TextColumn::make('time_out')
                    ->label('Time out')
                    ->dateTime()
                    ->placeholder('On duty')
                    ->sortable(),

                Tables\Columns\TextColumn::make('hours')
                    ->label('Hours')
                    ->state(fn (DriverAttendance $record) => number_format($record->hours(), 2)),
            ])
            ->filters([
                Tables\Filters\Filter::make('today')
                    ->query(fn (Builder $query) => $query->whereDate('time_in', today())),
                Tables\Filters\Filter::make('on_duty')
                    ->label('Currently on duty')
                    ->query(fn (Builder $query) => $query->whereNull('time_out')),
                Tables\Filters\SelectFilter::make('driver_id')->label('Driver')
                    ->options(fn () => \App\Models\DriverProfile::with('user')->get()->mapWithKeys(fn ($d) => [$d->id => ($d->user?->name ?? $d->code)])->all()),
            ])
            ->headerActions([Ui::exportAll('driver_attendance')])
            ->actions([Ui::exportRow('driver_attendance')]);
    }

    public static function canCreate(): bool { return false; }
    public static function canEdit(Model $record): bool { return false; }
    public static function canDelete(Model $record): bool { return false; }
    public static function canDeleteAny(): bool { return false; }

    public static function getPages(): array
    {
        return ['index' => DriverAttendanceResource\Pages\ListDriverAttendances::route('/')];
    }
}
