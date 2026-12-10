<?php

namespace App\Services;

use App\Models\OfflineSyncKey;
use App\Models\User;
use DomainException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/** Replays actions queued on a driver's phone. Each key is applied at most once. */
class OfflineSyncService
{
    public function __construct(private BoardingService $boarding, private TripService $trips)
    {
    }

    /** @return array{key:string,accepted:bool,message:string} */
    public function apply(User $driver, array $action): array
    {
        $key = $action['key'];

        if ($done = OfflineSyncKey::where('key', $key)->first()) {
            return $this->result($key, $done->accepted, 'Already synced. '.$done->message);
        }

        $row = ['key' => $key, 'user_id' => $driver->id, 'action' => $action['type']];

        try {
            DB::transaction(function () use ($driver, $action, $row) {
                // Claim the key first so a parallel retry fails on the unique index.
                OfflineSyncKey::create($row + ['accepted' => true, 'message' => 'Saved']);
                $this->run($driver, $action);
            });
        } catch (DomainException $e) {
            OfflineSyncKey::firstOrCreate(['key' => $key], $row + ['accepted' => false, 'message' => $e->getMessage()]);

            return $this->result($key, false, $e->getMessage());
        } catch (QueryException $e) {
            if (! OfflineSyncKey::where('key', $key)->exists()) {
                throw $e;
            }

            return $this->result($key, true, 'Already synced.');
        }

        return $this->result($key, true, 'Saved');
    }

    private function run(User $driver, array $action): void
    {
        $trip = $driver->driverProfile->trips()->find($action['trip_id'])
            ?? throw new DomainException('This is not your trip.');

        // Trust the phone's time only if it is recent and not in the future.
        $at = Carbon::parse($action['at'])->setTimezone(config('app.timezone'));
        $at = $at->between(now()->subDay(), now()) ? $at : now();

        match ($action['type']) {
            'board' => $this->boarding->board($trip, (string) ($action['code'] ?? ''), (int) $action['station_id'], $driver, $at),
            'alight' => $this->boarding->alight($trip, (int) ($action['rider_id'] ?? 0), (int) $action['station_id'], $driver, $at),
            'checkpoint' => $this->trips->checkpoint($trip, (int) $action['station_id'], $driver->id),
        };
    }

    private function result(string $key, bool $accepted, string $message): array
    {
        return compact('key', 'accepted', 'message');
    }
}
