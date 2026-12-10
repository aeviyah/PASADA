<?php

namespace App\Filament\Admin\Resources;

use App\Enums\AppearanceStatus;
use App\Filament\Admin\Resources\TrolleyAppearanceResource\Pages;
use App\Filament\Concerns\Ui;
use App\Models\TrolleyAppearance;
use App\Services\AppearanceService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;

class TrolleyAppearanceResource extends AdminResource
{
    protected static ?string $model = TrolleyAppearance::class;

    protected static ?string $navigationGroup = 'Fleet';

    protected static ?string $navigationIcon = 'heroicon-o-paint-brush';

    protected static ?string $modelLabel = 'skit look';

    public static function form(Form $form): Form
    {
        return $form->schema([

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with('trolley.liveAppearance', 'submitter'))
            ->defaultSort('updated_at', 'desc')
            ->columns([
                Tables\Columns\ViewColumn::make('preview')->label('Look')->view('filament.tables.skit-preview'),
                Tables\Columns\TextColumn::make('trolley.code')->label('Skit')->searchable(),
                Tables\Columns\TextColumn::make('version'),
                Tables\Columns\TextColumn::make('submitter.name')->label('Driver'),
                Tables\Columns\TextColumn::make('status')->badge(),
            ])
            ->filters([Tables\Filters\SelectFilter::make('status')->options(AppearanceStatus::class)])
            ->headerActions([Ui::exportAll('trolley_appearance')])
            ->actions([
                Ui::exportRow('trolley_appearance'),
                Tables\Actions\Action::make('studio')->label('Edit in studio')->icon('heroicon-o-paint-brush')->url(fn () => \App\Filament\Admin\Pages\SkitGallery::getUrl()),
                Tables\Actions\Action::make('compare')->icon('heroicon-o-eye')
                    ->modalContent(fn (TrolleyAppearance $record) => view('filament.appearance-compare', ['record' => $record]))
                    ->modalSubmitAction(false),
                Tables\Actions\Action::make('approve')->icon('heroicon-o-check')->requiresConfirmation()
                    ->visible(fn (TrolleyAppearance $record) => auth()->user()->isAdmin() && $record->status === AppearanceStatus::Submitted)
                    ->action(fn (TrolleyAppearance $record) => Ui::run(fn () => app(AppearanceService::class)->review($record, true, auth()->user()), 'Approved')),
                Tables\Actions\Action::make('reject')->icon('heroicon-o-x-mark')
                    ->visible(fn (TrolleyAppearance $record) => auth()->user()->isAdmin() && $record->status === AppearanceStatus::Submitted)
                    ->form([Forms\Components\TextInput::make('reason')->required()->maxLength(200)])
                    ->action(fn (TrolleyAppearance $record, array $data) => Ui::run(fn () => app(AppearanceService::class)->review($record, false, auth()->user(), $data['reason']), 'Rejected')),
                Tables\Actions\Action::make('revert')->label('Revert to this')->icon('heroicon-o-arrow-uturn-left')->requiresConfirmation()
                    ->visible(fn (TrolleyAppearance $record) => auth()->user()->isAdmin() && $record->status === AppearanceStatus::Approved)
                    ->action(fn (TrolleyAppearance $record) => Ui::run(fn () => app(AppearanceService::class)->revert($record, auth()->user()), 'Reverted')),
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
            'index' => Pages\ListTrolleyAppearance::route('/'),
        ];
    }
}
