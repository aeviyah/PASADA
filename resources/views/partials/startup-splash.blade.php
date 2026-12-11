<section id="pz-startup" class="pz-startup" role="dialog" aria-modal="true" aria-labelledby="pz-startup-title" aria-describedby="pz-startup-caption">
    <div class="pz-startup-glow pz-startup-glow--one" aria-hidden="true"></div>
    <div class="pz-startup-glow pz-startup-glow--two" aria-hidden="true"></div>
    <div class="pz-startup-track" aria-hidden="true">
        <span class="pz-startup-trolley"><x-pasada.skit running lights label="PASADA trolley" /></span>
    </div>
    <div class="pz-startup-content">
        <div class="pz-startup-brand">
            <img src="{{ asset('images/logo.svg') }}" alt="">
            <span>PASADA</span>
        </div>
        <span class="pz-startup-kicker">{{ app()->getLocale() === 'fil' ? 'MOBILIDAD SA RILES' : 'RAIL MOBILITY' }}</span>
        <h1 id="pz-startup-title">{{ app()->getLocale() === 'fil' ? 'Tara, biyahe na.' : 'Let’s Ride.' }}</h1>
        <p id="pz-startup-caption">{{ app()->getLocale() === 'fil' ? 'Mas madaling magplano, sumakay, at sumubaybay.' : 'Plan your trip, board with confidence, and follow your journey.' }}</p>
        <button class="pz-startup-cta" type="button" data-startup-dismiss>
            {{ app()->getLocale() === 'fil' ? 'Magsimula' : 'Get started' }}
            <span aria-hidden="true">&rarr;</span>
        </button>
        <span class="pz-startup-footnote">BOOK <i></i> RIDE <i></i> TRACK</span>
    </div>
</section>
<script src="{{ asset('js/pasada-startup.js') }}?v={{ filemtime(public_path('js/pasada-startup.js')) }}"></script>
