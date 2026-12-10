<details class="psd-lo">
    <summary>{{ __('pasada.logout_others') }}</summary>
    <form method="POST" action="{{ route('logout.others') }}">
        @csrf
        <input type="password" name="password" required autocomplete="current-password" placeholder="{{ __('pasada.password') }}" class="psd-input">
        <button type="submit" class="psd-btn">{{ __('pasada.confirm') }}</button>
    </form>
</details>
