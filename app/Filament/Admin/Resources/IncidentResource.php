<?php

namespace App\Filament\Admin\Resources;

use App\Enums\IncidentStatus;
use App\Filament\Admin\Resources\IncidentResource\Pages;
use App\Filament\Concerns\Ui;
use App\Models\Incident;
use App\Support\Notify;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;

class IncidentResource extends AdminResource
{
    protected static ?string $model = Incident::class;

    protected static ?string $navigationGroup = 'Operations';

    protected static ?string $navigationIcon = 'heroicon-o-exclamation-triangle';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('title')->disabled(),
            Forms\Components\Textarea::make('details')->disabled(),
            Forms\Components\Placeholder::make('evidence')->content(fn (Incident $record) => $record->evidence_path ? 'Private evidence attached' : 'No evidence attached'),
            Forms\Components\Select::make('status')->options(IncidentStatus::class)->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('created_at')->date(),
                Tables\Columns\TextColumn::make('driver.user.name')->label('Driver'),
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\TextColumn::make('status')->badge(),
            ])
            ->filters([Tables\Filters\SelectFilter::make('status')->options(IncidentStatus::class)])
            ->headerActions([Ui::exportAll('incident')])
            ->actions([
                Ui::exportRow('incident'),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('evidence')->label('View evidence')->icon('heroicon-o-photo')
                    ->visible(fn (Incident $record) => filled($record->evidence_path))
                    ->url(fn (Incident $record) => route('incident-evidence.show', $record), true),
                Tables\Actions\EditAction::make()->after(fn (Incident $record) => Notify::user($record->driver->user, 'Incident updated', $record->title.': '.$record->status->getLabel())),
            ]);
    }

    public static function canCreate(): bool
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
            'index' => Pages\ListIncident::route('/'),
        ];
    }
}
