<?php

namespace App\Filament\Admin\Resources\ChatFaqResource\Pages;

use App\Filament\Admin\Resources\ChatFaqResource;
use App\Support\HasExportActions;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListChatFaqs extends ListRecords
{
    use HasExportActions;

    protected static string $resource = ChatFaqResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make(), $this->exportGroup()];
    }

    protected function exportTitle(): string
    {
        return 'ChatFaqs report';
    }

    protected function exportHeadings(): array
    {
        return ChatFaqResource::exportHeadings();
    }

    protected function exportRow($record): array
    {
        return ChatFaqResource::exportRow($record);
    }
}
