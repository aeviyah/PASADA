<?php

namespace App\Filament\Passenger\Pages;

use App\Support\ManagesNotificationPreferences;
use Filament\Pages\Page;

class NotificationPreferences extends Page
{
    use ManagesNotificationPreferences;

    protected static string $view = 'filament.notification-preferences';

    protected static ?string $navigationGroup = 'Account';
}
