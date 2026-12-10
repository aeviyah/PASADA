<?php

namespace App\Filament\Admin\Resources\PaymentResource\Pages;

use App\Filament\Admin\Resources\PaymentResource;
use App\Support\HasExportActions;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPayments extends ListRecords
{
    use HasExportActions;

    protected static string $resource = PaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [$this->exportGroup()];
    }

    protected function exportTitle(): string
    {
        return 'Payments report';
    }

    protected function exportHeadings(): array
    {
        return PaymentResource::exportHeadings();
    }

    protected function exportRow($record): array
    {
        return PaymentResource::exportRow($record);
    }
}
