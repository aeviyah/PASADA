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
            <input id="code" name="code" type="text" inputmode="numeric" maxlength="6" minlength="6" pattern="[0-9]{6}" autocomplete="one-time-code" aria-label="Six-digit authenticator code" aria-invalid="{{ $errors->has('code') ? 'true' : 'false' }}" aria-describedby="{{ $errors->has('code') ? 'code-error' : '' }}" required autofocus>
            @error('code')<p id="code-error" class="pz-field-error" role="alert">{{ $message }}</p>@enderror
            <button class="psd-btn" type="submit">Verify</button>
        </form>
    </section>
</x-pasada.layout>
