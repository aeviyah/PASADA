<x-pasada.layout :title="__('pasada.station')">
    <section class="pz-sec" style="padding-top:40px">
        <div class="pz-head"><span class="pz-tag">{{ __('pasada.station') }}</span><h1 style="margin:.2rem 0">{{ __('pasada.hall.title') }}</h1><p>{{ __('pasada.hall.lead') }}</p></div>
        <x-pasada.live-display :slides="$slides" />
        <p><a class="pb-btn" href="{{ url('/passenger/trips') }}">{{ __('pasada.hall.book_this') }}</a> <a class="pb-btn ghost" href="{{ route('public.fleet') }}">{{ __('pasada.fleet') }}</a></p>
    </section>
    <script src="{{ asset('js/pasada-live-display.js') }}" defer></script>
</x-pasada.layout>
