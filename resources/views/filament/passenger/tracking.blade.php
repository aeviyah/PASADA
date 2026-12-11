<x-filament-panels::page>
    <p>Positions are checkpoints reported by the driver, not GPS.</p>
    <div wire:poll.15s class="tracking-trip-list">
        @forelse($trips as $trip)
            @php
                $stations = $trip->route->stations;
                $passed = $stations->filter(fn ($s) => $s->pivot->sequence_number <= ($trip->current_sequence ?? 0))->count();
                $percent = $stations->count() > 1 ? max(0, $passed - 1) / ($stations->count() - 1) * 100 : 0;
            @endphp
            <x-filament::section :heading="$trip->reference.' · '.$trip->route->name" class="tracking-trip-card">
                <p><span class="psd-badge">{{ $trip->status->getLabel() }}</span>
                    Last update: {{ $trip->trackingUpdates->last()?->created_at->format('M d, g:i A') ?? 'none yet' }}</p>
                <div class="tracking-route-progress">
                    <div class="tracking-route-track"></div>
                    <div style="position:absolute;top:0;left:{{ $percent }}%;transform:translateX(-50%);width:72px;transition:left 1s ease">
                        <x-pasada.skit :running="$trip->status->value === 'in_service'" label="Skit position" />
                    </div>
                </div>
                <ol class="tracking-station-list">
                    @foreach($stations as $station)
                        <li>{{ $station->pivot->sequence_number <= ($trip->current_sequence ?? 0) ? '●' : '○' }} {{ $station->name }}</li>
                    @endforeach
                </ol>
            </x-filament::section>
        @empty
            <p>You have no upcoming or running trips to track.</p>
        @endforelse
    </div>
</x-filament-panels::page>
