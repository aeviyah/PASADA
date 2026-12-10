<!doctype html>
<html>
<head>
<meta charset="utf-8">
@php $receipt = $doc['paper'] === 'receipt'; @endphp
<style>
    @page { margin: {{ $receipt ? '8px' : '30px 30px 62px' }}; }
    body { font-family: DejaVu Sans, sans-serif; color: #12263A; font-size: {{ $receipt ? '9px' : '10px' }}; }
    table { border-collapse: collapse; }
    .stripe td { height: 6px; padding: 0; }
    .brand { width: 100%; margin-top: 8px; }
    .logo { background: #1F4E79; color: #FFFFFF; font-size: {{ $receipt ? '13px' : '20px' }}; font-weight: bold; letter-spacing: 4px; padding: 8px 14px; border-radius: 10px; }
    .logo small { display: block; font-size: 7px; letter-spacing: 2px; color: #BFE3F0; font-weight: normal; margin-top: 2px; }
    .co { font-size: 13px; font-weight: bold; color: #1F4E79; }
    .gen { font-size: 8px; color: #5A7088; text-align: right; }
    .rail { border-top: 3px dashed #8DB4E2; margin: 10px 0 2px; height: 0; }
    .rail2 { border-top: 2px solid #A9B7E8; margin: 0 0 10px; height: 0; }
    .title { background: #EAF4EE; border-left: 6px solid #A9B7E8; padding: 7px 10px; margin-bottom: 8px; }
    .title h1 { margin: 0; font-size: 15px; color: #1F4E79; }
    .title div { font-size: 9px; color: #5A7088; margin-top: 2px; }
    .meta { width: 100%; margin-bottom: 8px; }
    .meta td { padding: 4px 8px; border: 1px solid #D5E4EE; background: #F6FAFD; }
    .meta td.k { width: 28%; font-weight: bold; color: #1F4E79; background: #EAF2F9; }
    .data { width: 100%; margin-top: 6px; }
    .data th { background: #1F4E79; color: #FFFFFF; text-align: left; padding: 6px 5px; font-size: {{ $receipt ? '8px' : '9px' }}; border: 1px solid #1F4E79; }
    .data td { padding: 5px; border: 1px solid #D5E4EE; vertical-align: top; }
    .data tr.z td { background: #F2F8FC; }
    .totals { margin-top: 10px; width: 100%; }
    .totals td { padding: 6px 10px; background: #EEF2F7; border: 1px solid #C5CFDB; font-weight: bold; color: #2B3C52; }
    .totals td.v { text-align: right; background: #C5CFDB; color: #0F1B2B; width: 30%; }
    .qr { text-align: center; margin: 10px 0; }
    .sign { display: inline-block; width: 38%; margin: 40px 5% 0; border-top: 1px solid #1F4E79; text-align: center; padding-top: 3px; color: #1F4E79; }
    .foot { position: fixed; bottom: -44px; left: 0; right: 0; font-size: 8px; color: #5A7088; text-align: center; }
    .foot .num:after { content: counter(page); }
</style>
</head>
<body>
    @if(! $receipt)
        <div class="foot">
            <table class="stripe" width="100%" style="margin-bottom:4px"><tr><td style="background:#8CC4EE"></td><td style="background:#A9B7E8"></td><td style="background:#C5CFDB"></td><td style="background:#4F8FC2"></td></tr></table>
            {{ $doc['footer'] }} &middot; Page <span class="num"></span>
        </div>
    @endif

    <table class="stripe" width="100%"><tr><td style="background:#8CC4EE"></td><td style="background:#A9B7E8"></td><td style="background:#C5CFDB"></td><td style="background:#4F8FC2"></td></tr></table>
    <table class="brand"><tr>
        <td width="1%" style="white-space:nowrap"><div class="logo">PASADA<small>RIDE &middot; TRACK &middot; BOOK</small></div></td>
        <td style="padding-left:12px"><div class="co">{{ $doc['company'] }}</div></td>
        <td class="gen">Generated<br><strong>{{ $doc['generated'] }}</strong></td>
    </tr></table>
    <div class="rail"></div><div class="rail2"></div>

    <div class="title">
        <h1>{{ $doc['title'] }}</h1>
        @if($doc['subtitle'])<div>{{ $doc['subtitle'] }}</div>@endif
    </div>

    @if($doc['meta'])
        <table class="meta">
            @foreach($doc['meta'] as $label => $value)<tr><td class="k">{{ $label }}</td><td>{{ $value }}</td></tr>@endforeach
        </table>
    @endif
    @if($doc['qr'])<div class="qr"><img src="{{ $doc['qr'] }}" width="130" height="130" alt="QR"></div>@endif

    @if($doc['headings'])
        <table class="data">
            <thead><tr>@foreach($doc['headings'] as $heading)<th>{{ $heading }}</th>@endforeach</tr></thead>
            <tbody>
            @forelse($doc['rows'] as $row)
                <tr class="{{ $loop->even ? 'z' : '' }}">@foreach($row as $value)<td>{{ $value }}</td>@endforeach</tr>
            @empty
                <tr><td colspan="{{ count($doc['headings']) }}">No records.</td></tr>
            @endforelse
            </tbody>
        </table>
    @endif

    @if($doc['totals'])
        <table class="totals">
            @foreach($doc['totals'] as $label => $value)<tr><td>{{ $label }}</td><td class="v">{{ $value }}</td></tr>@endforeach
        </table>
    @endif
    @foreach($doc['signatures'] as $signature)<div class="sign">{{ $signature }}</div>@endforeach
    @if($receipt)<p style="text-align:center;color:#5A7088">{{ $doc['footer'] }}</p>@endif
</body>
</html>
