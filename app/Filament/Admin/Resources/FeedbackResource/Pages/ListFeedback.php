<?php

namespace App\Filament\Admin\Resources\FeedbackResource\Pages;

use App\Filament\Admin\Resources\FeedbackResource;
use App\Filament\Concerns\HasExportActions;
use Filament\Resources\Pages\ListRecords;

class ListFeedback extends ListRecords
{
    use HasExportActions;

    protected static string $resource = FeedbackResource::class;

    protected function getHeaderActions(): array
    {
        return [$this->exportAction()];
    }

    protected function exportColumns(): array
    {
        return [
            'Booking' => fn ($r) => $r->booking->reference,
            'Rating' => fn ($r) => $r->rating,
            'Comment' => fn ($r) => $r->comment,
        ];
    }
}
