<!doctype html>
<html lang="en" data-theme="{{ request()->cookie('pasada_theme') === 'dark' ? 'dark' : 'light' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Offline mode | PASADA Driver</title>
    <link rel="manifest" href="{{ asset('driver.webmanifest') }}">
    <link rel="stylesheet" href="{{ asset('css/pasada-ui.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pasada-polish.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pasada-redesign.css') }}">
</head>
<body class="psd-site">
    <main id="psd-offline" data-user="{{ $userId }}" data-sync="{{ route('driver.sync') }}" data-token-url="{{ route('driver.sync.token') }}">
        <h1>Driver offline mode</h1>
        <p><span id="psd-net" class="psd-badge" role="status"></span> <span id="psd-pending" class="psd-badge"></span>
            <button type="button" class="psd-btn" id="psd-sync">Sync now</button>
            <a href="{{ url('/driver') }}">Back to portal</a></p>
        <p>Payments and payouts are not available offline.</p>
        <section class="psd-glass">
            <label for="psd-trip">Trip</label>
            <select id="psd-trip" class="psd-select" required aria-label="Choose a trip"></select>
            <label for="psd-station">Station where you are</label>
            <select id="psd-station" class="psd-select" required aria-label="Choose a station"></select>
            <button type="button" class="psd-btn" id="psd-checkpoint">Post checkpoint</button>
            <form id="psd-code-form">
                <label for="psd-code">QR token or TKT- reference</label>
                <input id="psd-code" type="text" autocomplete="off" maxlength="100" required aria-label="QR token or ticket reference">
                <button class="psd-btn">Board</button>
            </form>
        </section>
        <section class="psd-glass"><h2>Manifest</h2><div id="psd-riders"></div></section>
        <section class="psd-glass"><h2>Sync results</h2><ul id="psd-results" aria-live="polite"></ul></section>
    </main>
    <script type="application/json" id="psd-manifest">@json($manifest, JSON_HEX_TAG)</script>
    <script src="{{ asset('js/pasada-offline.js') }}"></script>
</body>
</html>
