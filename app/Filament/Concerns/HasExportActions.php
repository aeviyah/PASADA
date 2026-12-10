<?php

namespace App\Filament\Concerns;

use App\Services\DocumentExporter;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;

/** One Print / Export dropdown that respects the active search and filters. */
trait HasExportActions
{
    /** @return array<string,\Closure> heading => value resolver */
    abstract protected function exportColumns(): array;

    protected function exportTitle(): string
    {
        return strip_tags((string) $this->getTitle());
    }

    protected function exportAction(): ActionGroup
    {
        $actions = [];

        foreach (['pdf' => 'PDF', 'docx' => 'Word', 'xlsx' => 'Excel'] as $format => $label) {
            $actions[] = Action::make('export_'.$format)
                ->label($label)
                ->icon('heroicon-o-document-arrow-down')
                ->action(function () use ($format) {
                    $columns = $this->exportColumns();
                    $records = $this->getFilteredTableQuery()->limit(5000)->get();
                    $search = $this->tableSearch ?? '';

                    return DocumentExporter::download($format, [
                        'title' => $this->exportTitle(),
                        'subtitle' => $search ? 'Search: '.$search : 'Current filters applied',
                        'headings' => array_keys($columns),
                        'rows' => $records->map(fn ($r) => array_values(array_map(fn ($get) => (string) $get($r), $columns)))->all(),
                        'totals' => ['Records' => $records->count()],
                    ]);
                });
        }

        return ActionGroup::make($actions)->label('Print / Export')->icon('heroicon-o-printer')->button();
    }
}
