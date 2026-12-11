{{-- Departures grouped per route so North and South sit side by side; every row opens a zoomed detail card. --}}
@php
    $groups = $trips->groupBy(fn ($t) => $t->route?->name ?? __('pasada.departures.route_fallback'))->sortKeys();
    $payload = fn ($trip) => [
        'ref' => $trip->reference, 'route' => $trip->route?->name, 'time' => $trip->departs_at->translatedFormat('g:i A'),
        'departs' => $trip->departs_at->translatedFormat('D, M j · g:i A'), 'skit' => $trip->trolley?->code, 'capacity' => (int) $trip->trolley?->capacity,
        'left' => max(0, (int) $trip->trolley?->capacity - (int) ($trip->seats_taken ?? 0)), 'status' => $trip->status?->getLabel(),
        'stations' => ($trip->route?->stations ?? collect())->map(fn ($s) => ['name' => $s->name, 'min' => $s->pivot->minutes_from_start])->values()->all(),
        'book' => url('/passenger/trips'),
    ];
@endphp
@if($groups->isEmpty())
    <div class="pz-board pz-glass"><header><span>{{ __('pasada.departures.empty_title') }}</span><span>{{ now()->translatedFormat('D, M j') }}</span></header><p class="pz-empty">{{ __('pasada.departures.empty') }}</p></div>
@else
    <div class="pz-two">
        @foreach($groups as $name => $rows)
            <div class="pz-board pz-glass">
                <header><span>{{ $name }} <span class="n">&middot; {{ $rows->count() }}</span></span><span>{{ now()->translatedFormat('D, M j') }}</span></header>
                @foreach($rows as $trip)
                    @php $left = max(0, (int) $trip->trolley?->capacity - (int) ($trip->seats_taken ?? 0)); @endphp
                    <button type="button" class="pz-row" style="grid-template-columns:92px 1fr auto" data-pz-trip='@json($payload($trip))' aria-label="{{ __('pasada.departures.row_label', ['route' => $name, 'time' => $trip->departs_at->translatedFormat('g:i A')]) }}">
                        <span class="t">{{ $trip->departs_at->format('H:i') }}</span>
                        <span><strong>{{ $trip->reference }}</strong><small>{{ $trip->departs_at->translatedFormat('D, M d · g:i A') }}</small></span>
                        <span class="pz-chip {{ $left === 0 ? 'out' : ($left <= 3 ? 'low' : '') }}">{{ $left ? __('pasada.departures.seats_left', ['count' => $left]) : __('pasada.departures.full') }}</span>
                    </button>
                @endforeach
            </div>
        @endforeach
    </div>
    <p class="pz-hintline">{{ __('pasada.departures.hint') }}</p>
@endif
