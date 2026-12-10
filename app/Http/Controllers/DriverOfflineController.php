<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Services\OfflineSyncService;
use Illuminate\Http\Request;

class DriverOfflineController extends Controller
{
    public function page(Request $request)
    {
        $user = $this->driver($request);

        $trips = $user->driverProfile->trips()
            ->with('route.stations', 'bookings.riders.ticket', 'bookings.riders.boarding', 'bookings.riders.alighting')
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->where('departs_at', '<', now()->addDay())
            ->orderBy('departs_at')->get();

        // Minimum passenger data: rider name, ticket reference and state.
        $manifest = $trips->map(fn ($trip) => [
            'id' => $trip->id,
            'label' => $trip->reference.' '.$trip->route->name,
            'stations' => $trip->route->stations->map(fn ($s) => ['id' => $s->id, 'name' => $s->name])->values(),
            'riders' => $trip->bookings->where('status.value', 'confirmed')->flatMap->riders->map(fn ($r) => [
                'id' => $r->id,
                'name' => $r->rider_name,
                'code' => $r->ticket->reference,
                'state' => $r->alighting ? 'alighted' : ($r->boarding ? 'on_board' : 'waiting'),
            ])->values(),
        ])->values();

        return view('driver.offline', ['manifest' => $manifest, 'userId' => $user->id]);
    }

    public function token(Request $request)
    {
        $this->driver($request);

        return response()->json(['token' => csrf_token()]);
    }

    public function sync(Request $request, OfflineSyncService $service)
    {
        $user = $this->driver($request);
        $data = $request->validate([
            'actions' => ['required', 'array', 'max:100'],
            'actions.*.key' => ['required', 'string', 'max:64'],
            'actions.*.type' => ['required', 'in:board,alight,checkpoint'],
            'actions.*.trip_id' => ['required', 'integer'],
            'actions.*.station_id' => ['required', 'integer'],
            'actions.*.at' => ['required', 'date'],
            'actions.*.code' => ['nullable', 'string', 'max:100'],
            'actions.*.rider_id' => ['nullable', 'integer'],
        ]);

        return response()->json(['results' => array_map(fn ($a) => $service->apply($user, $a), $data['actions'])]);
    }

    private function driver(Request $request)
    {
        $user = $request->user();
        abort_unless($user->role === UserRole::Driver && $user->is_active, 403);

        return $user;
    }
}
