<?php

namespace App\Filament\Admin\Resources\LoginHistoryResource\Pages;

use App\Filament\Admin\Resources\LoginHistoryResource;
use App\Filament\Concerns\HasExportActions;
use Filament\Resources\Pages\ListRecords;

class ListLoginHistory extends ListRecords
{
    use HasExportActions;

    protected static string $resource = LoginHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [$this->exportAction()];
    }

    protected function exportColumns(): array
    {
        return [
            'Time' => fn ($r) => $r->created_at->format('Y-m-d H:i'),
            'User' => fn ($r) => $r->user?->email,
            'Result' => fn ($r) => $r->success ? 'Success' : 'Failed',
            'IP' => fn ($r) => $r->ip,
            'Device' => fn ($r) => $r->device,
        ];
    }
}
