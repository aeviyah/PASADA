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
                        TextInput::make('phone')->tel()->regex(Rules::PHONE)->placeholder('09XXXXXXXXX')->maxLength(13)->validationMessages(['regex' => 'Enter a valid PH mobile number, such as 09123456789 or +639123456789.']),
                        $this->getPasswordFormComponent(),
                        $this->getPasswordConfirmationFormComponent(),
                    ])
                    ->statePath('data'),
            ),
        ];
    }

    protected function getNameFormComponent(): Component
    {
        return TextInput::make('name')->required()->maxLength(120)->regex(Rules::NAME)->validationMessages(['regex' => 'Use letters, spaces, hyphens, or apostrophes only.'])->live(onBlur: true)->autofocus();
    }

    protected function getPasswordFormComponent(): Component
    {
        return TextInput::make('password')
            ->password()
            ->revealable()
            ->required()
            ->rule(Password::min(12)->mixedCase()->numbers()->uncompromised())
            ->dehydrateStateUsing(fn ($state) => bcrypt($state))
            ->same('passwordConfirmation')
            ->helperText('Use at least 12 characters with uppercase, lowercase, and a number; avoid passwords in known data breaches.');
    }
}
