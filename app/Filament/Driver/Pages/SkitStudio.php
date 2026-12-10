<?php

namespace App\Filament\Driver\Pages;

/** "My Skit" uses exactly the same visual editor as "My Skit Look" (one editor, one look). */
class SkitStudio extends SkitCustomizer
{
    protected static ?string $slug = 'skit';

    protected static ?string $title = 'My Skit';

    protected static ?string $navigationGroup = null;

    protected static ?int $navigationSort = 4;

    public static function shouldRegisterNavigation(): bool
    {
        return true;
    }
}
