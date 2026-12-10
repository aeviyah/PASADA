<?php

use App\Http\Controllers\BackupController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\DriverOfflineController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\PreferenceController;
use App\Http\Controllers\PrintController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\TrolleyPhotoController;
use App\Http\Controllers\IncidentEvidenceController;
use App\Http\Controllers\AccountDataRequestController;
use Illuminate\Support\Facades\Route;

Route::controller(PublicController::class)->group(function () {
    Route::get('/', 'welcome')->name('welcome');
    Route::get('/portal', 'home')->name('home');
    Route::get('/trips', 'trips')->name('public.trips');
    Route::get('/routes', 'routes')->name('public.routes');
    Route::get('/fleet', 'fleet')->name('public.fleet');
    Route::get('/fleet/{code}/map', 'fleetVehicle')->middleware('throttle:60,1')->where('code', '[A-Za-z0-9-]+')->name('public.fleet.vehicle');
    Route::get('/station', 'station')->name('public.station');
    Route::get('/station/data', 'stationData')->middleware('throttle:60,1')->name('public.station.data');
    Route::get('/help', 'help')->name('public.help');
    Route::get('/track', 'track')->middleware('throttle:30,1')->name('public.track');
    Route::get('/verify', 'verify')->middleware('throttle:30,1')->name('public.verify');
});

// Laravel's auth middleware looks for a route named "login".
Route::redirect('/login', '/passenger/login')->name('login');
Route::get('/health', fn () => response()->json(['status' => 'ok']))->name('health');
Route::get('/private/trolley-photos/{photo}', TrolleyPhotoController::class)->middleware('auth')->whereNumber('photo')->name('trolley-photos.show');
Route::get('/private/incident-evidence/{incident}', IncidentEvidenceController::class)->middleware('auth')->whereNumber('incident')->name('incident-evidence.show');

Route::get('/lang/{locale}', [PreferenceController::class, 'locale'])->name('lang');

Route::middleware('auth')->group(function () {
    Route::post('/preferences/theme', [PreferenceController::class, 'theme'])->middleware('throttle:30,1')->name('preferences.theme');
    Route::get('/two-factor', [TwoFactorController::class, 'show'])->name('two-factor.show');
    Route::post('/two-factor', [TwoFactorController::class, 'verify'])->middleware('throttle:5,1')->name('two-factor.verify');

    Route::middleware(\App\Http\Middleware\EnsureTwoFactor::class)->group(function () {
        Route::get('/print/{type}/{id}/{format}', PrintController::class)->whereNumber('id')->name('print');
        Route::get('/export/{entity}/{format}', [ExportController::class, 'list'])->whereIn('format', ['pdf', 'docx', 'xlsx'])->name('export.list');
        Route::get('/export/{entity}/{id}/{format}', [ExportController::class, 'record'])->whereNumber('id')->whereIn('format', ['pdf', 'docx', 'xlsx'])->name('export.record');
        Route::post('/logout-others', [PreferenceController::class, 'logoutOthers'])->middleware(['throttle:5,1', \Illuminate\Session\Middleware\AuthenticateSession::class])->name('logout.others');
        Route::get('/admin-backup', BackupController::class)->middleware('throttle:10,1')->name('backup.download');
        Route::post('/chatbot/message', ChatbotController::class)->middleware('throttle:20,1')->name('chatbot.message');
        Route::post('/account/data-requests', [AccountDataRequestController::class, 'store'])->middleware('throttle:5,1')->name('account.data-requests.store');
        Route::post('/chatbot/support-ticket', [ChatbotController::class, 'supportTicket'])->middleware('throttle:5,1')->name('chatbot.support-ticket');

        Route::controller(DriverOfflineController::class)->group(function () {
            Route::get('/driver-offline', 'page')->name('driver.offline');
            Route::get('/driver-sync/token', 'token')->name('driver.sync.token');
            Route::post('/driver-sync', 'sync')->middleware('throttle:60,1')->name('driver.sync');
        });
    });
});
