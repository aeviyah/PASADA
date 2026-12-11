<?php

namespace App\Filament\Admin\Resources;

use App\Enums\UserRole;
use App\Filament\Admin\Resources\UserResource\Pages;
use App\Filament\Concerns\Ui;
use App\Models\User;
use App\Support\Rules;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Password;

class UserResource extends AdminResource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationGroup = 'System';

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->required()->maxLength(120)->regex(Rules::NAME)->validationMessages(['regex' => 'Use letters, spaces, hyphens, or apostrophes only.'])->live(onBlur: true),
            Forms\Components\TextInput::make('email')->email()->required()->maxLength(255)->unique(ignoreRecord: true),
            Forms\Components\TextInput::make('phone')->tel()->regex(Rules::PHONE)->maxLength(13)->placeholder('09XXXXXXXXX')->validationMessages(['regex' => 'Enter a valid PH mobile number, such as 09123456789 or +639123456789.']),
            Forms\Components\TextInput::make('password')->password()->revealable()
                ->rule(Password::min(12)->mixedCase()->numbers()->uncompromised())
                ->required(fn (string $operation) => $operation === 'create')
                ->dehydrated(fn ($state) => filled($state))
                ->helperText(fn (string $operation) => $operation === 'create'
                    ? 'Use at least 12 characters with uppercase, lowercase, and a number; avoid passwords in known data breaches.'
                    : 'Leave blank to keep the current password. A new password needs at least 12 characters, uppercase, lowercase, and a number.'),
            Forms\Components\Select::make('role')->options(UserRole::class)->required()
                ->disabled(fn (?User $record) => (bool) $record?->is(auth()->user())),
            Forms\Components\Toggle::make('is_active')->default(true)
                ->disabled(fn (?User $record) => (bool) $record?->is(auth()->user())),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('email')->searchable(),
                Tables\Columns\TextColumn::make('role')->badge(),
                Tables\Columns\IconColumn::make('is_active')->boolean()->label('Active'),
            ])
            ->filters([Tables\Filters\SelectFilter::make('role')->options(UserRole::class)])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('license')->icon('heroicon-o-identification')
                    ->visible(fn (User $record) => auth()->user()->isAdmin() && $record->driverProfile !== null)
                    ->fillForm(fn (User $record) => ['license_number' => $record->driverProfile->license_number])
                    ->form([Forms\Components\TextInput::make('license_number')->maxLength(40)])
                    ->action(fn (User $record, array $data) => Ui::run(fn () => $record->driverProfile->update($data))),
                Ui::printGroup('idcard', label: 'ID card', visible: fn (User $record) => $record->driverProfile !== null || $record->passengerProfile !== null),
            ]);
    }

    public static function canViewAny(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUser::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
