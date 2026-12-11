<?php

namespace App\Support;

use Filament\Enums\ThemeMode;
use Filament\Panel;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\MaxWidth;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Blade;

/** Shared PASADA panel configuration for the blue and slate interface. */
class MonochromeTheme
{
    public static function apply(Panel $panel, string $name = 'PASADA'): Panel
    {
        return $panel
            ->brandName($name)
            ->brandLogo(fn () => view('filament.brand'))
            ->brandLogoHeight('2.25rem')
            ->favicon(asset('images/favicon.svg'))
            ->darkMode(true)
            ->defaultThemeMode(ThemeMode::Light)
            ->sidebarCollapsibleOnDesktop()
            ->maxContentWidth(MaxWidth::Full)
            ->colors([
                'primary' => \App\Providers\Filament\MonochromeTheme::BLUE,
                'gray' => \App\Providers\Filament\MonochromeTheme::SLATE,
                'danger' => Color::Orange,
                'success' => Color::Green,
                'warning' => Color::Amber,
                'info' => \App\Providers\Filament\MonochromeTheme::STEEL,
            ])
            ->renderHook(PanelsRenderHook::HEAD_END, fn () => view('filament.hooks.head')->render())
            ->renderHook(PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE, fn () => view('filament.hooks.login')->render())
            ->renderHook(PanelsRenderHook::BODY_END, fn () => view('filament.hooks.body')->render());
    }
}
