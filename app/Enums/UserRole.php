<?php

namespace App\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum UserRole: string implements HasLabel, HasIcon
{
    case Admin = 'admin';
    case Auditor = 'auditor';
    case Driver = 'driver';
    case Passenger = 'passenger';

    public function getLabel(): string
    {
        return ucfirst($this->value);
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::Admin => 'heroicon-m-shield-check',
            self::Auditor => 'heroicon-m-eye',
            self::Driver => 'heroicon-m-truck',
            self::Passenger => 'heroicon-m-user',
        };
    }
}
