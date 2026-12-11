<details class="psd-lo">
    <summary>{{ __('pasada.logout_others') }}</summary>
    <form method="POST" action="{{ route('logout.others') }}">
        @csrf
        <label for="logout-others-password">{{ __('pasada.password') }}</label>
        <input id="logout-others-password" type="password" name="password" required autocomplete="current-password" placeholder="{{ __('pasada.password') }}" class="psd-input" aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" aria-describedby="{{ $errors->has('password') ? 'logout-others-password-error' : '' }}">
        @error('password')<p id="logout-others-password-error" class="pz-field-error" role="alert">{{ $message }}</p>@enderror
        <button type="submit" class="psd-btn">{{ __('pasada.confirm') }}</button>
    </form>
</details>
