<?php

namespace App\Filament\Support;

use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Model;

/** Auditor can view, filter and print only; everything else is admin. */
abstract class AdminResource extends Resource
{
    protected static function isAdmin(): bool
    {
        return (bool) auth()->user()?->hasRole('admin');
    }

    public static function canCreate(): bool
    {
        return static::isAdmin();
    }

    public static function canEdit(Model $record): bool
    {
        return static::isAdmin();
    }

    public static function canDelete(Model $record): bool
    {
        return static::isAdmin();
    }

    public static function canDeleteAny(): bool
    {
        return static::isAdmin();
    }
}
