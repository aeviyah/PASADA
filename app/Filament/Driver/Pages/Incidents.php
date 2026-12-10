<?php

namespace App\Filament\Driver\Pages;

use App\Filament\Concerns\TablePage;
use App\Filament\Concerns\Ui;
use App\Models\Incident;
use App\Support\Notify;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Tables;
use Filament\Tables\Table;

class Incidents extends TablePage
{
    protected static ?string $slug = 'incidents';

    /** Shadowed by the Resource with the same slug (the Resource owns the route); keep out of navigation. */
    protected static bool $shouldRegisterNavigation = false;

    public static function canAccess(): bool
    {
        return false;
    }

    protected static ?string $navigationIcon = 'heroicon-o-exclamation-triangle';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('report')->label('Report incident')
                ->form([
                    Select::make('trip_id')->label('Trip (optional)')
                        ->options(fn () => auth()->user()->driverProfile->trips()->latest('departs_at')->limit(20)->pluck('reference', 'id')),
                    TextInput::make('title')->required()->maxLength(120),
                    Textarea::make('details')->required()->maxLength(2000),
                ])
                ->action(fn (array $data) => Ui::run(function () use ($data) {
                    $driver = auth()->user()->driverProfile;
                    abort_if($data['trip_id'] && ! $driver->trips()->whereKey($data['trip_id'])->exists(), 403);
                    Incident::create($data + ['driver_id' => $driver->id, 'status' => 'open']);
                    Notify::admins('New incident', $data['title']);
                }, 'Incident sent')),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => Incident::query()->with('trip')->where('driver_id', auth()->user()->driverProfile->id))
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('created_at')->date(),
                Tables\Columns\TextColumn::make('trip.reference')->placeholder('-'),
                Tables\Columns\TextColumn::make('title'),
                Tables\Columns\TextColumn::make('status')->badge(),
            ]);
    }
}
