<x-pasada.layout :title="__('pasada.routes')">
    <section class="pz-sec" style="padding-top:40px">
        <div class="pz-head rv"><span class="pz-tag">{{ __('pasada.public_pages.routes.tag') }}</span><h2>{{ __('pasada.public_pages.routes.title') }}</h2><p>{{ __('pasada.public_pages.routes.lead') }}</p></div>
        <div class="pz-grid2">
            @forelse($routes as $route)
                <article class="pz-route pz-glass pz-spot rv" data-pz-route data-base="{{ $route->fareRule?->base_fare ?? 0 }}" data-per="{{ $route->fareRule?->per_station ?? 0 }}">
                    <h3>{{ $route->name }}</h3>
                    <p>{{ __('pasada.home.routes.stations', ['count' => $route->stations->count()]) }} @if($route->fareRule) &middot; {{ __('pasada.public_pages.routes.fare_from') }} &#8369;{{ number_format($route->fareRule->base_fare, 2) }} @endif</p>
                    <div class="pz-line"><i></i>@foreach($route->stations as $station)<button type="button" class="pz-st" data-name="{{ $station->name }}" data-seq="{{ $loop->iteration }}" data-min="{{ $station->pivot->minutes_from_start }}" data-landmark="{{ $station->landmark }}" aria-label="{{ __('pasada.public_pages.routes.stop', ['name' => $station->name, 'number' => $loop->iteration]) }}"><b></b><span>{{ $station->name }}</span></button>@endforeach</div>
                    <div class="pz-stinfo" data-info hidden aria-live="polite"></div>
                    <p class="pz-hintline">{{ __('pasada.public_pages.routes.station_hint') }}</p>
                    <ol style="margin:22px 0 0;padding-left:20px;color:var(--pz-mute);font-size:.92rem;line-height:1.8">
                        @foreach($route->stations as $station)<li>{{ $station->name }} <small>(+{{ $station->pivot->minutes_from_start }} min)</small></li>@endforeach
                    </ol>
                </article>
            @empty
                <p class="pz-glass pz-empty">{{ __('pasada.public_pages.routes.empty') }}</p>
            @endforelse
        </div>
    </section>
</x-pasada.layout>
