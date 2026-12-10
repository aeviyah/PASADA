<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum Role: string implements HasLabel, HasIcon, HasColor
{
    case Admin = 'admin';
    case Auditor = 'auditor';
    case Driver = 'driver';
    case Passenger = 'passenger';

    public function getLabel(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Auditor => 'Auditor',
            self::Driver => 'Driver',
            self::Passenger => 'Passenger',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::Admin => 'heroicon-o-shield-check',
            self::Auditor => 'heroicon-o-eye',
            self::Driver => 'heroicon-o-truck',
            self::Passenger => 'heroicon-o-user',
        };
    }

    /** Monochrome app: status is told apart by icon + label, never colour alone. */
    public function getColor(): string|array|null
    {
        return 'gray';
    }
}
