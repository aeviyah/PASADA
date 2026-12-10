@props(['config' => [], 'running' => false, 'lights' => true, 'label' => 'Rail skit'])
@php
    $c = array_merge(\App\Services\AppearanceService::DEFAULTS, $config);
    $paint = ['leaf' => '#4FA36B', 'ocean' => '#3DA5C7', 'coral' => '#E2674A', 'sun' => '#F2BA4B', 'night' => '#1E2A44'][$c['paint'] ?? 'natural'] ?? null;
    $bodyFill = $paint ?? (['bamboo' => '#B98A4E', 'wood' => '#7A4E2E', 'steel' => '#2B3441'][$c['material'] ?? 'bamboo'] ?? '#B98A4E');
    $tone = ['silver' => '#547FAF', 'graphite' => '#294B75', 'white' => '#F6F4F4', 'gold' => '#E0A93B', 'leaf' => '#3F9160', 'coral' => '#D9593B'][$c['tone']] ?? '#547FAF';
@endphp
<svg {{ $attributes->class(['psd-skit', 'is-running' => $running, 'is-lit' => $lights]) }} viewBox="0 0 320 190" role="img" aria-label="{{ $label }}">
    <g class="psd-ties" stroke="#3a3a40" stroke-width="6">
        @for($x = -40; $x <= 360; $x += 32)<line x1="{{ $x }}" y1="172" x2="{{ $x - 8 }}" y2="184"/>@endfor
    </g>
    <line x1="0" y1="170" x2="320" y2="170" stroke="#547FAF" stroke-width="4"/>
    <g class="psd-body">
        <polygon class="psd-beam" points="268,112 320,88 320,150" fill="#FFFFFF"/>
        @if($c['canopy'] !== 'none')
            <path d="M70 100V45M250 100V45" stroke="{{ $tone }}" stroke-width="5"/>
            <path d="{{ $c['canopy'] === 'curved' ? 'M55 50Q160 8 265 50Z' : 'M55 38H265V50H55Z' }}" fill="{{ $tone }}"/>
        @endif
        @if($c['seats'] === 'front')
            @foreach([95, 145, 195] as $x)<path d="M{{ $x }} 112V78M{{ $x }} 100h22" stroke="{{ $tone }}" stroke-width="7" fill="none"/>@endforeach
        @else
            <path d="M85 98h150M95 98v14M225 98v14" stroke="{{ $tone }}" stroke-width="8" fill="none"/>
        @endif
        <rect x="50" y="112" width="220" height="22" rx="4" fill="{{ $bodyFill }}" stroke="{{ $tone }}" stroke-width="3"/>
        @if(($c['body'] ?? 'none') === 'bamboo')
            @foreach(range(70, 250, 30) as $x)<line x1="{{ $x }}" y1="114" x2="{{ $x }}" y2="132" stroke="{{ $tone }}" stroke-width="2"/>@endforeach
        @elseif(($c['body'] ?? 'none') === 'wood')
            <path d="M54 119h212M54 127h212" stroke="{{ $tone }}" stroke-width="1.5"/>
        @endif
        @if($c['decal'] !== '')<text x="160" y="128" text-anchor="middle" font-size="13" font-weight="700" fill="#FFFFFF">{{ $c['decal'] }}</text>@endif
        <circle class="psd-lamp" cx="268" cy="118" r="6" fill="#FFFFFF"/>
        <circle class="psd-lamp" cx="52" cy="118" r="4" fill="#547FAF"/>
    </g>
    @foreach([90, 230] as $x)
        <g class="psd-wheel" style="transform-origin: {{ $x }}px 150px">
            <circle cx="{{ $x }}" cy="150" r="18" fill="{{ $c['wheels'] === 'solid' ? '#3a3a40' : '#0A0A0B' }}" stroke="#547FAF" stroke-width="4"/>
            <path d="M{{ $x - 18 }} 150h36M{{ $x }} 132v36" stroke="#F6F4F4" stroke-width="2"/>
        </g>
    @endforeach
</svg>
