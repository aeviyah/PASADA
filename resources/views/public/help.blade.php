<x-pasada.layout title="Help">
    <section class="pz-sec" style="padding-top:40px">
        <div class="pz-head rv"><span class="pz-tag">FAQ</span><h2>Help</h2><p>Mga madalas itanong. Para sa iba pa, gamitin ang chat assistant sa kanang ibaba.</p></div>
        <div class="pz-grid2">
            @foreach([
                ['How do I book?', 'Register in the passenger portal, open Available Trips and press Book. Pay at the station to confirm.'],
                ['How do I board?', 'Show your QR ticket to the driver. Each ticket works once.'],
                ['Is tracking by GPS?', 'No. Positions are checkpoints reported by the driver.'],
                ['Can I cancel?', 'Unpaid bookings can be cancelled before the cancellation window closes. For paid bookings, visit the station office.'],
            ] as [$q, $a])
                <details class="pz-glass pz-spot rv" style="padding:20px 22px" @if($loop->first) open @endif>
                    <summary style="cursor:pointer;font-weight:800;font-size:1.05rem">{{ $q }}</summary>
                    <p style="margin:12px 0 0;color:var(--pz-mute);line-height:1.65">{{ $a }}</p>
                </details>
            @endforeach
        </div>
    </section>
</x-pasada.layout>
