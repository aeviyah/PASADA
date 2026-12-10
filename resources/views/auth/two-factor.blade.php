<x-pasada.layout title="Two-factor check">
    <section class="psd-glass psd-narrow">
        <h1>Two-factor check</h1>
        @if($enrolling)
            <p>Scan this with Google Authenticator or a similar app, then type the 6-digit code.</p>
            <img src="{{ $qr }}" alt="Authenticator QR code" class="psd-qr">
            <p>Or enter this key by hand: <code>{{ $secret }}</code></p>
        @else
            <p>Type the 6-digit code from your authenticator app.</p>
        @endif
        <form method="post" action="{{ route('two-factor.verify') }}">
            @csrf
            <label for="code">Code</label>
            <input id="code" name="code" inputmode="numeric" maxlength="6" pattern="\d{6}" required autofocus>
            @error('code')<p role="alert">{{ $message }}</p>@enderror
            <button class="psd-btn" type="submit">Verify</button>
        </form>
    </section>
</x-pasada.layout>
