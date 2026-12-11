<?php

namespace App\Filament\Passenger\Pages;

use App\Models\User;
use App\Services\IdGenerator;
use Filament\Forms\Components\Component;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Auth\Register as BaseRegister;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class Register extends BaseRegister
{
    protected function getNameFormComponent(): Component
    {
        return TextInput::make('name')->label('Full name')->required()->maxLength(80)
            ->regex("/^[\p{L}\p{M}][\p{L}\p{M}\s'\-]*$/u")->validationMessages(['regex' => 'Letters, spaces, hyphen and apostrophe only.'])
            ->autofocus();
    }

    protected function getPhoneFormComponent(): Component
    {
        return TextInput::make('phone')->label('Mobile (optional)')->tel()->inputMode('numeric')->placeholder('09XX XXX XXXX')
            ->mask('9999 999 9999')->dehydrateStateUsing(fn ($s) => $s ? preg_replace('/\s+/', '', $s) : null)
            ->rule('regex:/^(09\d{9}|\+639\d{9})$/')->validationMessages(['regex' => 'Use a PH mobile number: 09XX XXX XXXX.']);
    }

    protected function getPasswordFormComponent(): Component
    {
        return TextInput::make('password')->label('Password')->password()->revealable()->required()
            ->rule(Password::min(12)->mixedCase()->numbers()->uncompromised())->same('passwordConfirmation')
            ->dehydrateStateUsing(fn ($state) => $state)
            ->helperText('Use at least 12 characters with uppercase, lowercase, and a number; avoid passwords in known data breaches.');
    }

    protected function getForms(): array
    {
        return ['form' => $this->form($this->makeForm()->schema([
            $this->getNameFormComponent(), $this->getEmailFormComponent(), $this->getPhoneFormComponent(),
            $this->getPasswordFormComponent(), $this->getPasswordConfirmationFormComponent(),
        ])->statePath('data'))];
    }

    protected function handleRegistration(array $data): Model
    {
        return DB::transaction(function () use ($data) {
            $user = User::create($data);
            $user->assignRole('passenger');
            $user->passengerProfile()->create(['passenger_code' => IdGenerator::next('PSG', 'passenger_profiles', 'passenger_code')]);

            return $user;
        });
    }
}
