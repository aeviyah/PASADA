<x-pasada.layout title="Routes">
    <section class="pz-sec" style="padding-top:40px">
        <div class="pz-head rv"><span class="pz-tag">Network</span><h2>Routes and stations</h2><p>Bawat ruta, mga istasyon at tinatayang minuto mula sa simula.</p></div>
        <div class="pz-grid2">
            @forelse($routes as $route)
                <article class="pz-route pz-glass pz-spot rv" data-pz-route data-base="{{ $route->fareRule?->base_fare ?? 0 }}" data-per="{{ $route->fareRule?->per_station ?? 0 }}">
                    <h3>{{ $route->name }}</h3>
                    <p>{{ $route->stations->count() }} stations @if($route->fareRule) &middot; from &#8369;{{ number_format($route->fareRule->base_fare, 2) }} @endif</p>
                    <div class="pz-line"><i></i>@foreach($route->stations as $station)<button type="button" class="pz-st" data-name="{{ $station->name }}" data-seq="{{ $loop->iteration }}" data-min="{{ $station->pivot->minutes_from_start }}" data-landmark="{{ $station->landmark }}" aria-label="{{ $station->name }}, stop {{ $loop->iteration }}"><b></b><span>{{ $station->name }}</span></button>@endforeach</div>
                    <div class="pz-stinfo" data-info hidden aria-live="polite"></div>
                    <p class="pz-hintline">Tap a station for details. Tap two stations to see the fare and travel time between them.</p>
                    <ol style="margin:22px 0 0;padding-left:20px;color:var(--pz-mute);font-size:.92rem;line-height:1.8">
                        @foreach($route->stations as $station)<li>{{ $station->name }} <small>(+{{ $station->pivot->minutes_from_start }} min)</small></li>@endforeach
                    </ol>
                </article>
            @empty
                <p class="pz-glass pz-empty">No routes yet.</p>
            @endforelse
        </div>
    </section>
</x-pasada.layout>
