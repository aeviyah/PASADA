<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum TicketStatus: string implements HasLabel, HasIcon, HasColor
{
    case Valid = 'valid';
    case Used = 'used';
    case Cancelled = 'cancelled';

    public function getLabel(): string
    {
        return match ($this) {
            self::Valid => 'Valid',
            self::Used => 'Used',
            self::Cancelled => 'Cancelled',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::Valid => 'heroicon-m-check-circle',
            self::Used => 'heroicon-m-check-badge',
            self::Cancelled => 'heroicon-m-x-circle',
        };
    }

    public function getColor(): string
    {
        return 'gray';
    }
}
