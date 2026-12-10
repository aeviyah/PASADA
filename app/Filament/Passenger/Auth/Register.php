<?php

namespace App\Filament\Passenger\Auth;

use App\Support\Rules;
use Filament\Forms\Components\Component;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Auth\Register as BaseRegister;
use Illuminate\Validation\Rules\Password;

class Register extends BaseRegister
{
    protected function getForms(): array
    {
        return [
            'form' => $this->form(
                $this->makeForm()
                    ->schema([
                        $this->getNameFormComponent(),
                        $this->getEmailFormComponent(),
                        TextInput::make('phone')->tel()->regex(Rules::PHONE)->placeholder('09XXXXXXXXX')->maxLength(13),
                        $this->getPasswordFormComponent(),
                        $this->getPasswordConfirmationFormComponent(),
                    ])
                    ->statePath('data'),
            ),
        ];
    }

    protected function getNameFormComponent(): Component
    {
        return TextInput::make('name')->required()->maxLength(120)->regex(Rules::NAME)->live(onBlur: true)->autofocus();
    }

    protected function getPasswordFormComponent(): Component
    {
        return TextInput::make('password')
            ->password()
            ->revealable()
            ->required()
            ->rule(Password::min(12)->mixedCase()->numbers()->uncompromised())
            ->dehydrateStateUsing(fn ($state) => bcrypt($state))
            ->same('passwordConfirmation');
    }
}
