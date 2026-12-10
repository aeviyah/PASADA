<?php

namespace App\Filament\Driver\Pages;

use App\Support\ManagesNotificationPreferences;
use Filament\Pages\Page;

class NotificationPreferences extends Page
{
    use ManagesNotificationPreferences;

    protected static string $view = 'filament.notification-preferences';

    protected static ?string $navigationGroup = 'My Work';
}
