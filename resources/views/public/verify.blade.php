<x-pasada.layout title="Verify">
    <section class="pz-sec" style="padding-top:40px">
        <div class="pz-head rv"><span class="pz-tag">Verify</span><h2>Verify a ticket or receipt</h2><p>Valid, Used o Cancelled lang ang lalabas, kasama ang ruta at petsa.</p></div>
        <div class="psd-glass pz-spot" style="max-width:640px">
            <form method="get" style="display:grid;gap:10px">
                <label for="ref">Ticket (TKT-) or receipt (RCT-) reference</label>
                <input id="ref" name="ref" value="{{ $reference }}" required maxlength="24" placeholder="TKT-20261206-0001">
                <button class="pz-btn lg">Verify</button>
            </form>
            @if($reference && ! $result)<p role="alert" style="margin-top:14px">Reference not found.</p>@endif
            @if($result)
                <div class="pz-notice" style="margin-top:18px;padding:18px;border-radius:14px;background:var(--pz-red-soft)">
                    <div><span class="pz-tag">{{ $result['state'] }}</span><p style="margin-top:10px;color:var(--pz-text)">{{ $result['route'] }} &middot; {{ $result['date'] }}</p></div>
                </div>
            @endif
        </div>
    </section>
</x-pasada.layout>
