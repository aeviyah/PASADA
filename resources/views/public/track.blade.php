<x-pasada.layout title="Track">
    <section class="pz-sec" style="padding-top:40px">
        <div class="pz-head rv"><span class="pz-tag">Tracking</span><h2>Track a reference</h2><p>Status timeline lang ang ipinapakita. Walang pangalan o halaga. Ang posisyon ay checkpoint na inulat ng driver, hindi GPS.</p></div>
        <div class="psd-glass pz-spot" style="max-width:640px">
            <form method="get" style="display:grid;gap:10px">
                <label for="ref">Booking (BKG-) or trip (TRP-) reference</label>
                <input id="ref" name="ref" value="{{ $reference }}" required maxlength="24" placeholder="BKG-20261206-0001">
                <button class="pz-btn lg">Track</button>
            </form>
            @if($reference && ! $record)<p role="alert" style="margin-top:14px">Reference not found.</p>@endif
            @if($record)
                <p style="margin-top:18px"><span class="psd-badge">{{ $record->status->getLabel() }}</span></p>
                <div class="pz-line" style="margin:34px 0 18px"><i style="animation-duration:6s"></i><div class="pz-st"><b></b><span>Start</span></div><div class="pz-st"><b></b><span>En route</span></div><div class="pz-st"><b></b><span>Arrive</span></div></div>
                <ul style="list-style:none;padding:0;margin:0;display:grid;gap:8px">
                    @foreach($record->histories as $history)
                        <li style="padding:10px 14px;border-left:3px solid var(--pz-red);background:var(--pz-red-soft);border-radius:8px">{{ $history->created_at->format('M d, g:i A') }}: <strong>{{ ucwords(str_replace('_', ' ', $history->status)) }}</strong></li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>
</x-pasada.layout>
