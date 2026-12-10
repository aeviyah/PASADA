@extends('public.layout')
@section('title','Two-factor authentication')
@section('content')
<div class="glass" style="max-width:460px;margin:2rem auto;text-align:center">
  <h2>Two-factor authentication</h2>
  @if($setup)
    <p>Scan this QR with an authenticator app (Google Authenticator, Authy…), then enter the 6-digit code.</p>
    <img src="{{ $qr }}" width="200" alt="Authenticator QR"><p><small>Manual key: <code>{{ $secret }}</code></small></p>
  @else<p>Enter the 6-digit code from your authenticator app.</p>@endif
  <form method="POST" action="{{ route('two-factor.verify') }}">@csrf
    <input name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" autofocus required style="text-align:center;font-size:1.4rem;padding:.6rem;border-radius:12px;border:1px solid var(--border);background:transparent;color:inherit">
    @error('code')<p role="alert">⚠ {{ $message }}</p>@enderror
    <p><button class="btn primary" type="submit">Verify</button></p>
  </form>
</div>
@endsection
