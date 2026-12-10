<?php

namespace App\Support;

use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ActionGroup;

/** Row menu: PDF / Word / Excel through the central /print route (ownership checked server-side). */
class PrintActions
{
    public static function group(string $type, string $label = 'Print'): ActionGroup
    {
        $items = [];
        foreach (['pdf' => ['PDF', 'heroicon-o-document'], 'docx' => ['Word', 'heroicon-o-document-text'], 'xlsx' => ['Excel', 'heroicon-o-table-cells']] as $f => [$l, $i]) {
            $items[] = Action::make("print_{$type}_$f")->label($l)->icon($i)->url(fn ($record) => route('print', [$type, $record->getKey(), $f]), true);
        }

        return ActionGroup::make($items)->label($label)->icon('heroicon-o-printer')->tooltip("$label / export");
    }
}
