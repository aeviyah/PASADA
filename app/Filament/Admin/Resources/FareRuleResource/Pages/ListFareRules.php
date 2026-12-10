<?php

namespace App\Filament\Admin\Resources\FareRuleResource\Pages;

use App\Filament\Admin\Resources\FareRuleResource;
use App\Support\HasExportActions;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFareRules extends ListRecords
{
    use HasExportActions;

    protected static string $resource = FareRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make(), $this->exportGroup()];
    }

    protected function exportTitle(): string
    {
        return 'FareRules report';
    }

    protected function exportHeadings(): array
    {
        return FareRuleResource::exportHeadings();
    }

    protected function exportRow($record): array
    {
        return FareRuleResource::exportRow($record);
    }
}
