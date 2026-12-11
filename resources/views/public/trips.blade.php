<x-pasada.layout :title="__('pasada.trips')">
    <section class="pz-sec" style="padding-top:40px">
        <div class="pz-head rv"><span class="pz-tag">{{ __('pasada.departures.tag') }}</span><h2>{{ __('pasada.public_pages.trips.title') }}</h2><p>{{ __('pasada.public_pages.trips.lead') }}</p></div>
        @include('public.trip-table', ['trips' => $trips])
        <p style="margin-top:20px"><a class="pz-btn lg" href="{{ url('/passenger/login') }}">{{ __('pasada.departures.sign_in') }}</a></p>
    </section>
</x-pasada.layout>
