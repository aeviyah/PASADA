<?php

namespace App\Filament\Admin\Resources\UserResource\Pages;

use App\Filament\Admin\Resources\UserResource;
use App\Filament\Concerns\HasExportActions;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUser extends ListRecords
{
    use HasExportActions;

    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make(), $this->exportAction()];
    }

    protected function exportColumns(): array
    {
        return [
            'Name' => fn ($r) => $r->name,
            'Email' => fn ($r) => $r->email,
            'Role' => fn ($r) => $r->role->getLabel(),
            'Active' => fn ($r) => $r->is_active ? 'Yes' : 'No',
        ];
    }
}
