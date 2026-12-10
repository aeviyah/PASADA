<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Services\OfflineSyncService;
use Illuminate\Http\Request;

/** Backward-compatible controller for integrations that post directly to the sync endpoint. */
class OfflineSyncController extends Controller
{
    public function __invoke(Request $request, OfflineSyncService $service)
    {
        $user = $request->user();
        abort_unless($user && $user->role === UserRole::Driver && $user->is_active, 403);
        $data = $request->validate([
            'actions' => ['required', 'array', 'max:100'],
            'actions.*.key' => ['required', 'string', 'max:64'],
            'actions.*.type' => ['required', 'in:board,alight,checkpoint'],
            'actions.*.trip_id' => ['required', 'integer', 'exists:trips,id'],
            'actions.*.station_id' => ['required', 'integer', 'exists:stations,id'],
            'actions.*.at' => ['required', 'date'],
            'actions.*.code' => ['nullable', 'string', 'max:100'],
            'actions.*.rider_id' => ['nullable', 'integer', 'exists:booking_passengers,id'],
        ]);

        return response()->json(['results' => array_map(fn ($action) => $service->apply($user, $action), $data['actions'])]);
    }
}
