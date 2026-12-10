<?php

namespace App\Filament\Admin\Pages;

use App\Models\Trolley;
use App\Services\AppearanceService;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class SkitGallery extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-sparkles';
    protected static ?string $navigationGroup = 'Fleet';
    protected static string $view = 'filament.skit-gallery';

    public function skits()
    {
        return Trolley::with(['photos' => fn ($query) => $query->where('is_approved', true)])->where('status', '!=', 'inactive')->orderBy('code')->get();
    }

    public function canEdit(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    /** Called from the studio: publishes the edited look as the live version. */
    public function saveLook(int $id, array $config): bool
    {
        abort_unless($this->canEdit(), 403);

        try {
            app(AppearanceService::class)->publish(Trolley::findOrFail($id), $config, auth()->user());
        } catch (\Throwable $e) {
            Notification::make()->title('Could not publish look')->body($e->getMessage())->danger()->send();

            return false;
        }

        Notification::make()->title('Look published')->success()->send();

        return true;
    }

    public function isAdmin(): bool
    {
        return (bool) auth()->user()?->hasAnyRole(['admin', 'auditor']);
    }
}
