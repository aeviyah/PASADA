<?php

namespace App\Providers\Filament;

use App\Http\Middleware\EnsureTwoFactor;
use App\Http\Middleware\IdleTimeout;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetLocale;
use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class MonochromeTheme
{
    /** PASADA blue brand scale; shades are 'r, g, b' strings as Filament expects. */
    public const BLUE = [50 => '242, 246, 251', 100 => '227, 236, 246', 200 => '199, 218, 238', 300 => '157, 187, 221', 400 => '111, 152, 200', 500 => '84, 127, 175', 600 => '65, 107, 152', 700 => '52, 86, 121', 800 => '41, 75, 117', 900 => '32, 56, 88', 950 => '19, 34, 56'];

    /** Cool blue-gray neutral scale; shades follow Filament's RGB format. */
    public const SLATE = [50 => '244, 247, 251', 100 => '232, 238, 246', 200 => '208, 219, 233', 300 => '169, 188, 211', 400 => '122, 146, 178', 500 => '91, 111, 163', 600 => '73, 91, 130', 700 => '58, 73, 104', 800 => '30, 48, 76', 900 => '16, 30, 53', 950 => '11, 21, 36'];

    public const STEEL = [50 => '240, 247, 252', 100 => '222, 236, 247', 200 => '190, 217, 238', 300 => '140, 186, 224', 400 => '90, 152, 205', 500 => '70, 130, 180', 600 => '54, 104, 148', 700 => '45, 85, 120', 800 => '38, 70, 100', 900 => '32, 58, 84', 950 => '20, 36, 54'];

    public static function apply(Panel $panel, string $brand): Panel
    {
        return $panel
            ->brandName($brand)
            ->brandLogo(fn () => view('filament.brand'))
            ->brandLogoHeight('2.25rem')
            ->favicon(asset('images/favicon.svg'))
            ->colors([
                'primary' => self::BLUE,
                'gray' => self::SLATE,
                'info' => self::STEEL,
                'success' => Color::Green,
                'warning' => Color::Amber,
                'danger' => Color::Orange,
            ])
            ->darkMode(true)
            ->defaultThemeMode(ThemeMode::Light)
            ->sidebarCollapsibleOnDesktop()
            ->maxContentWidth('full')
            ->login()
            ->passwordReset()
            ->profile()
            ->databaseNotifications()
            ->databaseNotificationsPolling('15s')
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => view('filament.hooks.head')->render(),
            )
            ->renderHook(
                PanelsRenderHook::BODY_START,
                fn (): string => view('partials.startup-splash')->render(),
            )
            ->renderHook(
                PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE,
                fn (): string => view('filament.hooks.login')->render(),
            )
            ->renderHook(
                PanelsRenderHook::USER_MENU_BEFORE,
                fn (): string => view('filament.hooks.topbar-tools')->render(),
            )
            ->renderHook(
                PanelsRenderHook::SIDEBAR_NAV_END,
                fn (): string => auth()->check() ? Blade::render("@include('partials.logout-others')") : '',
            )
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn (): string => '<div class="pz-ambient" aria-hidden="true"><i class="pz-ambient-light pz-ambient-light--blue"></i><i class="pz-ambient-light pz-ambient-light--cyan"></i></div>'.'<script>(function(){if (\"serviceWorker\" in navigator) navigator.serviceWorker.register(\"/sw.js\").catch(function(){});function clearQueue(){try{Object.keys(sessionStorage).filter(function(k){return k.indexOf(\"psd-queue-\")===0;}).forEach(function(k){sessionStorage.removeItem(k);});}catch(e){}}document.addEventListener(\"submit\",function(e){if(e.target&&String(e.target.action).indexOf(\"logout\")>-1)clearQueue();},true);document.addEventListener(\"click\",function(e){var a=e.target.closest&&e.target.closest(\"a[href*=logout]\");if(a)clearQueue();},true);})();</script>'.(auth()->check() ? Blade::render("@include('chatbot.widget')") : ''),
            )
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                SetLocale::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                SecurityHeaders::class,
                IdleTimeout::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                EnsureTwoFactor::class,
            ]);
    }
}
