<?php

namespace Database\Seeders;

use App\Models\ChatFaqEntry;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['How do I book a trip?', 'book,magbook,paano mag,reserve', 'Log in as a passenger, open Available Trips, press Book, choose origin, destination and riders, then pay in My Bookings.'],
            ['How do QR tickets work?', 'qr,ticket,tiket', 'Each rider has one QR ticket. Show it to the driver; it works once and is cancelled if the booking is cancelled.'],
            ['Can I cancel?', 'cancel,kansel,refund', 'Yes, in My Bookings before the cancellation window closes.'],
            ['Where is my skit?', 'track,saan na,nasaan,location', 'Open Tracking. Positions are driver-reported checkpoints, not GPS.'],
            ['Contact', 'contact,station office,tulong,help', 'Visit the station office or use "Talk to admin" in the assistant.'],
        ];
        foreach ($rows as [$t, $k, $b]) {
            ChatFaqEntry::firstOrCreate(['title' => $t], ['audience' => 'all', 'keywords' => $k, 'body' => $b, 'is_active' => true]);
        }
    }
}
