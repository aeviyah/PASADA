<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\LoginHistoryResource\Pages;
use App\Models\LoginHistory;
use Filament\Forms;
use Filament\Forms\Form;
use App\Filament\Concerns\Ui;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class LoginHistoryResource extends AdminResource
{
    protected static ?string $model = LoginHistory::class;

    protected static ?string $navigationGroup = 'System';

    protected static ?string $navigationIcon = 'heroicon-o-finger-print';

    protected static ?string $modelLabel = 'sign-in record';

    protected static ?string $slug = 'login-history';

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('created_at')->dateTime('M d, g:i A'),
                Tables\Columns\TextColumn::make('user.email')->placeholder('Unknown')->searchable(),
                Tables\Columns\TextColumn::make('success')->formatStateUsing(fn ($state) => $state ? 'Success' : 'Failed'),
                Tables\Columns\TextColumn::make('ip'),
                Tables\Columns\TextColumn::make('device')->limit(50),
            ])
            ->headerActions([Ui::exportAll('login_history')])
            ->actions([
                Ui::exportRow('login_history'),]);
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

    public static function canViewAny(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListLoginHistory::route('/')];
    }
}
