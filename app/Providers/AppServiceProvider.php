<?php

namespace App\Providers;

use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetLocale;
use App\Listeners\RecordLogin;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Laravel's Blade compiler requires this directory to exist. ZIP extraction
        // and Windows copy operations may omit empty directories; create it before
        // framework providers boot so Filament login pages cannot fail with HTTP 500.
        foreach (([
            storage_path('framework/views'),
            storage_path('framework/cache/data'),
            storage_path('framework/sessions'),
            storage_path('framework/testing'),
            storage_path('logs'),
            base_path('bootstrap/cache'),
        ]) as $writablePath) {
            if (! is_dir($writablePath)) {
                @mkdir($writablePath, 0775, true);
            }
        }

        // Departure times are local Philippine time.
        config(['app.timezone' => 'Asia/Manila']);
        date_default_timezone_set('Asia/Manila');

        $this->app->register(Filament\AdminPanelProvider::class);
        $this->app->register(Filament\DriverPanelProvider::class);
        $this->app->register(Filament\PassengerPanelProvider::class);
    }

    public function boot(): void
    {
        Password::defaults(function () {
            $rule = Password::min(12)->mixedCase()->numbers();

            return $this->app->isProduction() ? $rule->uncompromised() : $rule;
        });

        $this->app['router']->pushMiddlewareToGroup('web', SecurityHeaders::class);
        $this->app['router']->pushMiddlewareToGroup('web', SetLocale::class);

        Event::listen(Login::class, [RecordLogin::class, 'login']);
        Event::listen(Failed::class, [RecordLogin::class, 'failed']);
    }
}
