<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ChatFaqEntryResource\Pages;
use App\Models\ChatFaqEntry;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ChatFaqEntryResource extends AdminResource
{
    protected static ?string $model = ChatFaqEntry::class;

    protected static ?string $navigationGroup = 'System';

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static ?string $modelLabel = 'chatbot answer';

    protected static ?string $slug = 'chatbot-answers';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('title')->required()->maxLength(120),
            Forms\Components\TextInput::make('keywords')->required()->maxLength(255)->helperText('Separate with commas.'),
            Forms\Components\Select::make('audience')->options(['all' => 'Everyone', 'passenger' => 'Passengers', 'driver' => 'Drivers', 'admin' => 'Admins'])->default('all')->required(),
            Forms\Components\Textarea::make('body')->required()->maxLength(2000)->rows(5),
            Forms\Components\Toggle::make('is_published')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\TextColumn::make('keywords'),
                Tables\Columns\TextColumn::make('audience')->badge(),
            ])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListChatFaqEntry::route('/')];
    }
}
