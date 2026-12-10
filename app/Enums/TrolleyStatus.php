<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum TrolleyStatus: string implements HasLabel, HasIcon, HasColor
{
    case Active = 'active';
    case InService = 'in_service';
    case Maintenance = 'maintenance';
    case Inactive = 'inactive';

    public function getLabel(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::InService => 'In Service',
            self::Maintenance => 'Under Maintenance',
            self::Inactive => 'Inactive',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::Active => 'heroicon-m-check-circle',
            self::InService => 'heroicon-m-play-circle',
            self::Maintenance => 'heroicon-m-wrench-screwdriver',
            self::Inactive => 'heroicon-m-pause-circle',
        };
    }

    public function getColor(): string
    {
        return 'gray';
    }
}
