<?php

namespace App\Support;

use App\Services\NotificationService;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;

trait ManagesNotificationPreferences
{
    public array $prefs = [];

    public function mount(): void
    {
        $rows = DB::table('notification_preferences')
            ->where('user_id', auth()->id())
            ->get()
            ->keyBy('event_key');

        foreach (NotificationService::EVENTS as $k => $label) {
            $this->prefs[$k] = [
                'in_app' => (bool) ($rows[$k]->in_app ?? true),
                'email' => (bool) ($rows[$k]->email ?? false),
            ];
        }
    }

    public function save(): void
    {
        $rules = ['prefs' => ['required', 'array']];

        foreach (NotificationService::EVENTS as $key => $label) {
            $rules["prefs.{$key}.in_app"] = ['required', 'boolean'];
            $rules["prefs.{$key}.email"] = ['required', 'boolean'];
        }

        $this->validate($rules);

        foreach ($this->prefs as $event => $p) {
            if (! array_key_exists($event, NotificationService::EVENTS)) {
                continue;
            }

            DB::table('notification_preferences')->updateOrInsert(
                [
                    'user_id' => auth()->id(),
                    'event_key' => $event,
                ],
                [
                    'in_app' => (bool) $p['in_app'],
                    'email' => (bool) $p['email'],
                ]
            );
        }

        Notification::make()
            ->title('Preferences saved')
            ->send();
    }

    public function events(): array
    {
        return NotificationService::EVENTS;
    }
}
