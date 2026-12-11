<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Support\AdminResource;
use App\Models\Route;
use App\Support\DeleteGuard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;

class RouteResource extends AdminResource
{
    protected static ?string $model = Route::class;
    protected static ?string $navigationIcon = 'heroicon-o-map';
    protected static ?string $navigationGroup = 'Operations';
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('code')->required()->unique(ignoreRecord: true)->maxLength(20),
            Forms\Components\TextInput::make('name')->required()->maxLength(120),
            Forms\Components\Textarea::make('description')->maxLength(2000)->columnSpanFull(),
            Forms\Components\Toggle::make('is_active')->default(true),
        ])->columns(2);
    }

    /** Legacy duplicate of another menu item; keep it out of the sidebar. */
    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('code')->searchable(), Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('stations_count')->counts('stations')->label('Stations'),
            Tables\Columns\IconColumn::make('is_active')->boolean(),
        ])->actions([Tables\Actions\ViewAction::make(), Tables\Actions\EditAction::make(), DeleteGuard::action(['trips' => 'trip(s)'])]);
    }

    public static function exportHeadings(): array
    {
        return ['Code', 'Route', 'Active'];
    }

    public static function exportRow($r): array
    {
        return [$r->code, $r->name, $r->is_active ? 'Yes' : 'No'];
    }

    public static function getRelations(): array
    {
        return [RouteResource\RelationManagers\StationsRelationManager::class];
    }

    public static function getPages(): array
    {
        return ['index' => RouteResource\Pages\ListRoutes::route('/'), 'create' => RouteResource\Pages\CreateRoute::route('/create'),
            'view' => RouteResource\Pages\ViewRoute::route('/{record}'), 'edit' => RouteResource\Pages\EditRoute::route('/{record}/edit')];
    }
}
