<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class MakeAdmin extends Command
{
    protected $signature = 'make:admin';

    protected $description = 'Create a PASADA administrator';

    public function handle(): int
    {
        $data = [
            'name' => $this->ask('Name'),
            'email' => $this->ask('Email'),
            'password' => $this->secret('Password (min 12, upper, lower, number)'),
        ];

        $validator = Validator::make($data, [
            'name' => ['required', 'regex:'.\App\Support\Rules::NAME],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', Password::min(12)->mixedCase()->numbers()->uncompromised()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        User::create($data + ['role' => 'admin', 'email_verified_at' => now()]);
        $this->info('Admin created. Sign in at /admin');

        return self::SUCCESS;
    }
}
