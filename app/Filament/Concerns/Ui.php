<?php

namespace App\Filament\Concerns;

use DomainException;
use Filament\Notifications\Notification;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ActionGroup;

class Ui
{
    /** Runs a service call and shows business-rule errors as a toast. */
    public static function run(\Closure $work, string $success = 'Saved'): bool
    {
        try {
            $work();
        } catch (DomainException $e) {
            Notification::make()->title($e->getMessage())->icon('heroicon-o-exclamation-triangle')->danger()->persistent()->send();

            return false;
        }

        Notification::make()->title($success)->success()->send();

        return true;
    }

    /** PDF / Word / Excel row menu. $id maps a record to the printed record's key. */
    public static function printGroup(string $type, ?\Closure $id = null, string $label = 'Print', ?\Closure $visible = null): ActionGroup
    {
        $actions = [];

        foreach (['pdf' => 'PDF', 'docx' => 'Word', 'xlsx' => 'Excel'] as $format => $name) {
            $action = Action::make($type.'_'.$format)
                ->label($name)
                ->icon('heroicon-o-document-arrow-down')
                ->url(function ($record) use ($type, $id, $format) {
                    $key = $id ? $id($record) : $record->getKey();

                    return $key ? route('print', [$type, $key, $format]) : null;
                })
                ->openUrlInNewTab();

            // A group hides itself when all of its actions are hidden.
            $actions[] = $visible ? $action->visible($visible) : $action;
        }

        return ActionGroup::make($actions)->label($label)->icon('heroicon-o-printer')->button();
    }

    /** PDF / Word / Excel with symbols: [format => [label, icon, colour]] */
    public const FORMATS = [
        'pdf' => ['PDF', 'heroicon-o-document-arrow-down', 'danger'],
        'docx' => ['Word', 'heroicon-o-document-text', 'info'],
        'xlsx' => ['Excel', 'heroicon-o-table-cells', 'success'],
    ];

    /** Row menu: export ONE record of an entity (see ExportRegistry) as PDF / Word / Excel. */
    public static function exportRow(string $entity, ?\Closure $id = null, string $label = 'Print / Export', ?\Closure $visible = null): ActionGroup
    {
        $actions = [];

        foreach (self::FORMATS as $format => [$name, $icon, $color]) {
            $action = Action::make($entity.'_row_'.$format)
                ->label($name)->icon($icon)->color($color)
                ->url(function ($record) use ($entity, $id, $format) {
                    $key = $id ? $id($record) : $record->getKey();

                    return $key ? route('export.record', [$entity, $key, $format]) : null;
                })
                ->openUrlInNewTab();

            $actions[] = $visible ? $action->visible($visible) : $action;
        }

        return ActionGroup::make($actions)->label($label)->icon('heroicon-o-printer')->button()->color('gray')->size('sm');
    }

    /** Table header menu: export the WHOLE list of an entity as PDF / Word / Excel. */
    public static function exportAll(string $entity, string $label = 'Print / Export all'): ActionGroup
    {
        $actions = [];

        foreach (self::FORMATS as $format => [$name, $icon, $color]) {
            $actions[] = \Filament\Tables\Actions\Action::make($entity.'_all_'.$format)
                ->label($name)->icon($icon)->color($color)
                ->url(route('export.list', [$entity, $format]))
                ->openUrlInNewTab();
        }

        return ActionGroup::make($actions)->label($label)->icon('heroicon-o-printer')->button()->color('gray');
    }
}
