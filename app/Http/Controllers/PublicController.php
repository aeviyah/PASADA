<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Booking;
use App\Models\QrTicket;
use App\Models\RailRoute;
use App\Models\Receipt;
use App\Models\Trip;
use App\Models\Trolley;
use App\Services\StationHallService;
use Illuminate\Http\Request;

/** Public pages never expose names, amounts or tokens. */
class PublicController extends Controller
{
    public function __construct(private StationHallService $hall)
    {
    }

    /** First screen: animated welcome before the portal (Station Hall). */
    public function welcome()
    {
        return view('public.welcome', ['welcome' => config('pasada.welcome')]);
    }

    public function home()
    {
        return view('public.home', [
            'slides' => $this->hall->slides(),
            'announcement' => Announcement::where('is_published', true)->latest()->first(),
            'trips' => $this->upcoming(8),
            'routes' => RailRoute::where('is_active', true)->with('stations', 'fareRule')->get(),
            'inService' => Trolley::whereIn('status', ['active', 'in_service'])->count(),
            'ridersToday' => \App\Models\BoardingRecord::whereDate('boarded_at', today())->count(),
            'fareFrom' => \App\Models\FareRule::min('base_fare'),
        ]);
    }

    public function trips()
    {
        return view('public.trips', ['trips' => $this->upcoming(30)]);
    }

    public function routes()
    {
        return view('public.routes', ['routes' => RailRoute::where('is_active', true)->with('stations', 'fareRule')->get()]);
    }

    public function fleet()
    {
        return view('public.fleet', [
            'trolleys' => Trolley::with('liveAppearance')->orderBy('code')->get(),
            'fleet' => $this->hall->fleet()->keyBy(fn ($row) => $row['trolley']->id),
        ]);
    }

    /** Station Hall: live trolley display page. */
    public function station()
    {
        return view('public.station', ['slides' => $this->hall->slides()]);
    }

    /** Polled by the display so seat counts stay in step with bookings. */
    public function stationData()
    {
        return response()->json(['slides' => $this->hall->slides(), 'generated_at' => now()->toIso8601String()])
            ->header('Cache-Control', 'no-store');
    }

    /** Vehicle detail + route map. The payload depends on who is signed in, so it is never cached. */
    public function fleetVehicle(Request $request, string $code)
    {
        $trolley = Trolley::where('code', $code)->firstOrFail();

        return response()->json($this->hall->vehicle($trolley, $request->user()))
            ->header('Cache-Control', 'no-store, private')->header('Vary', 'Cookie');
    }

    public function help()
    {
        return view('public.help');
    }

    public function track(Request $request)
    {
        $request->validate([
            'ref' => ['nullable', 'string', 'max:24', 'regex:/^(?:BKG|TRP)-\d{8}-\d+$/i'],
        ]);
        $reference = strtoupper(trim((string) $request->query('ref')));
        $record = match (true) {
            str_starts_with($reference, 'BKG-') => Booking::with('histories')->where('reference', $reference)->first(),
            str_starts_with($reference, 'TRP-') => Trip::with('histories')->where('reference', $reference)->first(),
            default => null,
        };

        return view('public.track', compact('reference', 'record'));
    }

    public function verify(Request $request)
    {
        $request->validate([
            'ref' => ['nullable', 'string', 'max:24', 'regex:/^(?:TKT|RCT)-\d{8}-\d+$/i'],
        ]);
        $reference = strtoupper(trim((string) $request->query('ref')));
        $result = null;

        if (str_starts_with($reference, 'TKT-') && $ticket = QrTicket::with('rider.booking.trip.route')->where('reference', $reference)->first()) {
            $trip = $ticket->rider->booking->trip;
            $result = ['state' => $ticket->status->getLabel(), 'route' => $trip->route->name, 'date' => $trip->departs_at->translatedFormat('M d, Y')];
        }

        if (str_starts_with($reference, 'RCT-') && $receipt = Receipt::with('payment.booking.trip.route')->where('reference', $reference)->first()) {
            $booking = $receipt->payment->booking;
            $result = [
                'state' => $booking->status->value === 'cancelled' ? 'Cancelled' : 'Valid',
                'route' => $booking->trip->route->name,
                'date' => $booking->trip->departs_at->translatedFormat('M d, Y'),
            ];
        }

        return view('public.verify', compact('reference', 'result'));
    }

    private function upcoming(int $limit)
    {
        return Trip::with('route.stations', 'trolley')
            ->withSum(['bookings as seats_taken' => fn ($q) => $q->where('status', '!=', 'cancelled')], 'quantity')
            ->where('status', 'scheduled')->where('departs_at', '>', now())
            ->orderBy('departs_at')->limit($limit)->get();
    }
}
