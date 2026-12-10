<?php

namespace App\Support;

use Filament\Enums\ThemeMode;
use Filament\Panel;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\MaxWidth;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Blade;

/** One shared look for all three panels: PASADA red and black, dark default, animated rail scene. */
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
            ->defaultThemeMode(ThemeMode::Dark)
            ->sidebarCollapsibleOnDesktop()
            ->maxContentWidth(MaxWidth::Full)
            ->colors([
                'primary' => Color::Red, 'gray' => Color::Neutral, 'danger' => Color::Rose,
                'success' => Color::Neutral, 'warning' => Color::Stone, 'info' => Color::Zinc,
            ])
            ->renderHook(PanelsRenderHook::HEAD_END, fn () => view('filament.hooks.head')->render())
            ->renderHook(PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE, fn () => view('filament.hooks.login')->render())
            ->renderHook(PanelsRenderHook::BODY_END, fn () => view('filament.hooks.body')->render());
    }
}
