<?php

namespace App\Filament\Admin\Resources;

use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables\Actions\DeleteAction;
use Illuminate\Database\Eloquent\Model;

/** Admins manage; auditors may only view, filter and print. */
abstract class AdminResource extends Resource
{
    public static function canViewAny(): bool
    {
        return (bool) auth()->user()?->isStaff();
    }

    public static function canView(Model $record): bool
    {
        return static::canViewAny();
    }

    public static function canCreate(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    public static function canEdit(Model $record): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    public static function canDelete(Model $record): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    /** @param array<int,string> $relations relations that block deletion */
    protected static function guardedDelete(array $relations): DeleteAction
    {
        return DeleteAction::make()->before(function (DeleteAction $action, Model $record) use ($relations) {
            $used = array_filter($relations, fn ($relation) => $record->{$relation}()->exists());

            if ($used) {
                Notification::make()
                    ->title('Cannot delete')
                    ->body('Related records exist: '.implode(', ', $used).'.')
                    ->danger()->persistent()->send();
                $action->halt();
            }
        });
    }
}
