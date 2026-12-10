<?php

namespace App\Support;

use Filament\Notifications\Notification;
use Filament\Tables\Actions\DeleteAction;
use Illuminate\Database\Eloquent\Model;

/** Friendly blocked-delete: names the related records instead of throwing a DB error. */
class DeleteGuard
{
    /** @param  array<string,string>  $relations relation method => label */
    public static function action(array $relations): DeleteAction
    {
        return DeleteAction::make()->before(function (Model $record, DeleteAction $action) use ($relations) {
            $blocking = [];
            foreach ($relations as $rel => $label) {
                $n = $record->{$rel}()->count();
                if ($n > 0) {
                    $blocking[] = "$n $label";
                }
            }
            if ($blocking) {
                Notification::make()->title('Cannot delete')->body('This record is still used by: '.implode(', ', $blocking).'.')->icon('heroicon-o-lock-closed')->persistent()->danger()->send();
                $action->cancel();
            }
        });
    }
}
