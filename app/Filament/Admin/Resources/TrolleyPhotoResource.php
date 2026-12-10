<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\TrolleyPhotoResource\Pages;
use App\Models\TrolleyPhoto;
use App\Filament\Concerns\Ui;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class TrolleyPhotoResource extends AdminResource
{
    protected static ?string $model = TrolleyPhoto::class;
    protected static ?string $navigationGroup = 'Fleet';
    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $modelLabel = 'skit photo';

    public static function table(Table $table): Table
    {
        return $table->modifyQueryUsing(fn ($query) => $query->with('trolley', 'uploader'))
            ->columns([
                Tables\Columns\ViewColumn::make('thumb')->label('Photo')->view('filament.tables.photo-thumb'),
                Tables\Columns\TextColumn::make('trolley.code')->label('Skit')->searchable(),
                Tables\Columns\TextColumn::make('uploader.name')->label('Uploaded by'),
                Tables\Columns\TextColumn::make('mime_type'),
                Tables\Columns\TextColumn::make('size_bytes')->numeric()->suffix(' bytes'),
                Tables\Columns\IconColumn::make('is_approved')->boolean(),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([Tables\Filters\TernaryFilter::make('is_approved')])
            ->headerActions([Ui::exportAll('trolley_photo')])
            ->actions([
                Ui::exportRow('trolley_photo'),
                Tables\Actions\Action::make('preview')->icon('heroicon-o-eye')->url(fn (TrolleyPhoto $record) => route('trolley-photos.show', $record), true),
                Tables\Actions\Action::make('approve')->icon('heroicon-o-check-circle')->requiresConfirmation()
                    ->visible(fn (TrolleyPhoto $record) => auth()->user()->isAdmin() && ! $record->is_approved)
                    ->action(fn (TrolleyPhoto $record) => $record->update(['is_approved' => true])),
                Tables\Actions\Action::make('revoke')->icon('heroicon-o-x-circle')->requiresConfirmation()
                    ->visible(fn (TrolleyPhoto $record) => auth()->user()->isAdmin() && $record->is_approved)
                    ->action(fn (TrolleyPhoto $record) => $record->update(['is_approved' => false])),
            ]);
    }

    public static function canCreate(): bool { return false; }
    public static function canEdit(Model $record): bool { return false; }
    public static function canDelete(Model $record): bool { return false; }
    public static function canDeleteAny(): bool { return false; }

    public static function getPages(): array
    {
        return ['index' => Pages\ListTrolleyPhotos::route('/')];
    }
}
