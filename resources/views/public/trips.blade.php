<x-pasada.layout title="Trips">
    <section class="pz-sec" style="padding-top:40px">
        <div class="pz-head rv"><span class="pz-tag">Schedule</span><h2>Upcoming trips</h2><p>Mga biyaheng bukas para sa booking. Mag-sign in para mag-book.</p></div>
        @include('public.trip-table', ['trips' => $trips])
        <p style="margin-top:20px"><a class="pz-btn lg" href="{{ url('/passenger/login') }}">Sign in to book</a></p>
    </section>
</x-pasada.layout>
