<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Support\AdminResource;
use App\Support\DeleteGuard;
use App\Support\PrintActions;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use App\Models\ChatFaqEntry;

class ChatFaqResource extends AdminResource
{
    protected static ?string $model = ChatFaqEntry::class;
    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';
    protected static ?string $navigationGroup = 'System';
    protected static ?string $modelLabel = 'Chatbot FAQ';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('audience')->options(['all' => 'All', 'passenger' => 'Passenger', 'driver' => 'Driver', 'admin' => 'Admin'])->required()->default('all'),
            Forms\Components\TextInput::make('title')->required()->maxLength(120), Forms\Components\Textarea::make('keywords')->helperText('Comma-separated, Tagalog/English/Taglish')->required()->maxLength(255),
            Forms\Components\Textarea::make('body')->required()->rows(4)->maxLength(2000), Forms\Components\Toggle::make('is_active')->default(true),
        ]);
    }

    /** Legacy duplicate of another menu item; keep it out of the sidebar. */
    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table->columns([Tables\Columns\TextColumn::make('title')->searchable(), Tables\Columns\TextColumn::make('audience')->badge(), Tables\Columns\IconColumn::make('is_active')->boolean()])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()->requiresConfirmation()]);
    }

    public static function exportHeadings(): array
    {
        return ['Title', 'Audience'];
    }

    public static function exportRow($r): array
    {
        return [$r->title, $r->audience];
    }

    public static function getPages(): array
    {
        return ['index' => ChatFaqResource\Pages\ListChatFaqs::route('/'), 'create' => ChatFaqResource\Pages\CreateChatFaq::route('/create'), 'view' => ChatFaqResource\Pages\ViewChatFaq::route('/{record}'), 'edit' => ChatFaqResource\Pages\EditChatFaq::route('/{record}/edit')];
    }
}
