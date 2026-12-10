<?php

namespace App\Filament\Passenger\Pages;

use App\Models\Trolley;
use Filament\Pages\Page;

class SkitGallery extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-sparkles';
    protected static ?string $navigationGroup = 'Travel';
    protected static string $view = 'filament.skit-gallery';

    public function skits()
    {
        return Trolley::with(['photos' => fn ($query) => $query->where('is_approved', true)])->where('status', '!=', 'inactive')->orderBy('code')->get();
    }

    public function canEdit(): bool
    {
        return false;
    }

    public function isAdmin(): bool
    {
        return (bool) auth()->user()?->hasAnyRole(['admin', 'auditor']);
    }
}
