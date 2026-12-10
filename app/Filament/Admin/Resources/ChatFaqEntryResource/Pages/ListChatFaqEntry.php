<?php

namespace App\Filament\Admin\Resources\ChatFaqEntryResource\Pages;

use App\Filament\Admin\Resources\ChatFaqEntryResource;
use App\Filament\Concerns\HasExportActions;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListChatFaqEntry extends ListRecords
{
    use HasExportActions;

    protected static string $resource = ChatFaqEntryResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make(), $this->exportAction()];
    }

    protected function exportColumns(): array
    {
        return [
            'Title' => fn ($r) => $r->title,
            'Keywords' => fn ($r) => $r->keywords,
            'Audience' => fn ($r) => $r->audience,
        ];
    }
}
