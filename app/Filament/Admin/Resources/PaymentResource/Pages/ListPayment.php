<?php

namespace App\Filament\Admin\Resources\PaymentResource\Pages;

use App\Filament\Admin\Resources\PaymentResource;
use App\Filament\Concerns\HasExportActions;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPayment extends ListRecords
{
    use HasExportActions;

    protected static string $resource = PaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [\Filament\Actions\Action::make('daily')->label('Today\'s collections (PDF)')->icon('heroicon-o-document-chart-bar')->url(route('print', ['daily', 0, 'pdf']))->openUrlInNewTab(), $this->exportAction()];
    }

    protected function exportColumns(): array
    {
        return [
            'Receipt' => fn ($r) => $r->receipt->reference,
            'Booking' => fn ($r) => $r->booking->reference,
            'Amount' => fn ($r) => $r->amount,
            'Paid' => fn ($r) => $r->paid_at->format('Y-m-d H:i'),
            'Received by' => fn ($r) => $r->receiver->name,
        ];
    }
}
