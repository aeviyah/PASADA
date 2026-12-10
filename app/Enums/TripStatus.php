<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum TripStatus: string implements HasLabel, HasIcon, HasColor
{
    case Scheduled = 'scheduled';
    case Ready = 'ready';
    case InService = 'in_service';
    case Delayed = 'delayed';
    case Arrived = 'arrived';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function getLabel(): string
    {
        return match ($this) {
            self::Scheduled => 'Scheduled',
            self::Ready => 'Ready',
            self::InService => 'In Service',
            self::Delayed => 'Delayed',
            self::Arrived => 'Arrived',
            self::Completed => 'Completed',
            self::Cancelled => 'Cancelled',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::Scheduled => 'heroicon-m-calendar',
            self::Ready => 'heroicon-m-hand-raised',
            self::InService => 'heroicon-m-play-circle',
            self::Delayed => 'heroicon-m-clock',
            self::Arrived => 'heroicon-m-map-pin',
            self::Completed => 'heroicon-m-check-badge',
            self::Cancelled => 'heroicon-m-x-circle',
        };
    }

    public function getColor(): string
    {
        return 'gray';
    }
}
