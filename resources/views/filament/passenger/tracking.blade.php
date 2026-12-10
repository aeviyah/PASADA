<x-filament-panels::page>
    <p>Positions are checkpoints reported by the driver, not GPS.</p>
    <div wire:poll.15s>
        @forelse($trips as $trip)
            @php
                $stations = $trip->route->stations;
                $passed = $stations->filter(fn ($s) => $s->pivot->sequence_number <= ($trip->current_sequence ?? 0))->count();
                $percent = $stations->count() > 1 ? max(0, $passed - 1) / ($stations->count() - 1) * 100 : 0;
            @endphp
            <x-filament::section :heading="$trip->reference.' · '.$trip->route->name">
                <p><span class="psd-badge">{{ $trip->status->getLabel() }}</span>
                    Last update: {{ $trip->trackingUpdates->last()?->created_at->format('M d, g:i A') ?? 'none yet' }}</p>
                <div style="position:relative;height:56px;margin:0 30px">
                    <div style="position:absolute;left:0;right:0;top:44px;border-top:3px double #747A83"></div>
                    <div style="position:absolute;top:0;left:{{ $percent }}%;transform:translateX(-50%);width:72px;transition:left 1s ease">
                        <x-pasada.skit :running="$trip->status->value === 'in_service'" label="Skit position" />
                    </div>
                </div>
                <ol style="display:flex;justify-content:space-between;gap:4px;font-size:.75rem">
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
