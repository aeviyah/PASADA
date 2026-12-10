<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum PaymentStatus: string implements HasLabel, HasIcon, HasColor
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Failed = 'failed';
    case Refunded = 'refunded';

    public function getLabel(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Paid => 'Paid',
            self::Failed => 'Failed',
            self::Refunded => 'Refunded',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::Pending => 'heroicon-o-clock',
            self::Paid => 'heroicon-o-banknotes',
            self::Failed => 'heroicon-o-exclamation-triangle',
            self::Refunded => 'heroicon-o-arrow-uturn-left',
        };
    }

    /** Monochrome app: status is told apart by icon + label, never colour alone. */
    public function getColor(): string|array|null
    {
        return 'gray';
    }
}
