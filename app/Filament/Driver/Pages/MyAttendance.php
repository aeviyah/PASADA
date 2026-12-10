<?php

namespace App\Filament\Driver\Pages;

use App\Models\DriverAttendance;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class MyAttendance extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-clock';
    protected static ?string $navigationGroup = 'My Work';
    protected static string $view = 'filament.driver.attendance';

    /** Duplicate of the table-based Attendance page; keep it out of the menu. */
    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public function open(): ?DriverAttendance
    {
        return DriverAttendance::where('driver_id', auth()->user()->driverProfile?->id ?? 0)->whereNull('time_out')->latest()->first();
    }

    public function history()
    {
        return DriverAttendance::where('driver_id', auth()->user()->driverProfile?->id ?? 0)->latest('time_in')->limit(15)->get();
    }

    public function clockIn(): void
    {
        if ($this->open()) {
            Notification::make()->title('Already clocked in')->warning()->send();

            return;
        }
        DriverAttendance::create(['driver_id' => auth()->user()->driverProfile->id, 'time_in' => now()]);
        Notification::make()->title('Clocked in')->icon('heroicon-o-clock')->send();
    }

    public function clockOut(): void
    {
        $o = $this->open();
        if (! $o) {
            return;
        }
        $o->update(['time_out' => now()]);
        Notification::make()->title('Clocked out')->send();
    }
}
