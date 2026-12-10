<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\FeedbackResource\Pages;
use App\Models\Feedback;
use Filament\Forms;
use Filament\Forms\Form;
use App\Filament\Concerns\Ui;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class FeedbackResource extends AdminResource
{
    protected static ?string $model = Feedback::class;

    protected static ?string $navigationGroup = 'Passengers';

    protected static ?string $navigationIcon = 'heroicon-o-star';

    protected static ?string $modelLabel = 'feedback';

    protected static ?string $slug = 'feedback';

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('booking.reference')->searchable(),
                Tables\Columns\TextColumn::make('rating')->sortable(),
                Tables\Columns\TextColumn::make('comment')->wrap(),
            ])
            ->headerActions([Ui::exportAll('feedback')])
            ->actions([
                Ui::exportRow('feedback'),]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListFeedback::route('/')];
    }
}
