<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['company_name' => 'PASADA', 'print_footer' => 'PASADA - BOOK. RIDE. TRACK.', 'booking_cutoff_minutes' => 30, 'cancellation_window_minutes' => 120,
            'base_fare' => 20, 'per_station_fare' => 10, 'earning_per_trip' => 150, 'earning_per_passenger' => 10] as $k => $v) {
            Setting::firstOrCreate(['key' => $k], ['value' => (string) $v]);
        }
    }
}
