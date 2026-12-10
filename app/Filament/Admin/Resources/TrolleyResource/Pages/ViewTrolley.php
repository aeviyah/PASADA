<?php

namespace App\Filament\Admin\Resources\TrolleyResource\Pages;

use App\Filament\Admin\Resources\TrolleyResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewTrolley extends ViewRecord
{
    protected static string $resource = TrolleyResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\EditAction::make()];
    }
}
