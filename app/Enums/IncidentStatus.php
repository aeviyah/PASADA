<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum IncidentStatus: string implements HasLabel, HasIcon, HasColor
{
    case Open = 'open';
    case Reviewing = 'reviewing';
    case Resolved = 'resolved';

    public function getLabel(): string
    {
        return match ($this) {
            self::Open => 'Open',
            self::Reviewing => 'Reviewing',
            self::Resolved => 'Resolved',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::Open => 'heroicon-m-exclamation-circle',
            self::Reviewing => 'heroicon-m-eye',
            self::Resolved => 'heroicon-m-check-circle',
        };
    }

    public function getColor(): string
    {
        return 'gray';
    }
}
