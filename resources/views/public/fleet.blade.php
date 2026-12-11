<x-pasada.layout :title="__('pasada.fleet')">
    <section class="pz-sec" style="padding-top:40px">
        <div class="pz-head rv"><span class="pz-tag">Fleet</span><h2>{{ __('pasada.fleet_page.title') }}</h2><p>{{ __('pasada.fleet_page.lead') }}</p></div>
        <div class="pz-fleet-tools" data-fleet-tools role="group" aria-label="Filter fleet">
            <button type="button" data-filter="all" aria-pressed="true">All</button>
            @foreach($trolleys->map(fn ($t) => $t->status->getLabel())->unique() as $label)<button type="button" data-filter="{{ $label }}" aria-pressed="false">{{ $label }}</button>@endforeach
            <button type="button" data-360>&#10227; 360&deg; view</button>
        </div>
        <div class="psd-rail" tabindex="0" aria-label="Skit rail">
            @forelse($trolleys as $trolley)
                <button type="button" class="psd-rail-item psd-glass"
                    data-code="{{ $trolley->code }}" data-fleet="{{ $trolley->fleet_number }}" data-model="{{ $trolley->model }}"
                    data-capacity="{{ $trolley->capacity }}" data-status="{{ $trolley->status->getLabel() }}">
                    <x-pasada.skit
                        :config="$trolley->liveAppearance?->config ?? []"
                        :running="$trolley->status->value === 'in_service'"
                        :lights="in_array($trolley->status->value, ['active', 'in_service'])"
                        :label="$trolley->code" />
                    <strong>{{ $trolley->code }}</strong>
                    <span class="psd-badge">{{ $trolley->status->getLabel() }}</span>
                </button>
            @empty
                <p class="pz-empty">No skits yet.</p>
            @endforelse
        </div>
        <p style="margin-top:14px"><button type="button" class="pz-btn ghost" data-rail="-1">&larr; {{ __('pasada.fleet_page.prev') }}</button> <button type="button" class="pz-btn ghost" data-rail="1">{{ __('pasada.fleet_page.next_btn') }} &rarr;</button></p>
        @php $fi = ['dir'=>__('pasada.dir'),'avail'=>__('pasada.avail'),'status_map'=>__('pasada.status')] + __('pasada.fleet_page'); @endphp
        <section class="pb-card pb-fv" id="psd-info" aria-live="polite" hidden data-url="{{ route('public.fleet.vehicle', '__CODE__') }}" data-i18n='@json($fi)'>
            <div data-body></div>
            <span hidden data-field="code"></span><span hidden data-field="fleet"></span><span hidden data-field="model"></span><span hidden data-field="capacity"></span><span hidden data-field="status"></span>
            <p><a class="pb-btn" href="{{ route('public.trips') }}">{{ __('pasada.fleet_page.schedule') }}</a> <a class="pb-btn ghost" href="{{ url('/passenger/trips') }}">{{ __('pasada.fleet_page.book') }}</a></p>
        </section>
    </section>
    @push('head')<link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">@endpush
    <script src="{{ asset('vendor/leaflet/leaflet.js') }}" defer></script>
    <script src="{{ asset('js/pasada-gallery.js') }}" defer></script>
    <script src="{{ asset('js/pasada-fleet.js') }}" defer></script>
</x-pasada.layout>
