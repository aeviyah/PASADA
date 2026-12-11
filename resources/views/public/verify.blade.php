<x-pasada.layout :title="__('pasada.verify')">
    <section class="pz-sec" style="padding-top:40px">
        <div class="pz-head rv"><span class="pz-tag">{{ __('pasada.public_pages.verify.tag') }}</span><h2>{{ __('pasada.public_pages.verify.title') }}</h2><p>{{ __('pasada.public_pages.verify.lead') }}</p></div>
        <div class="psd-glass pz-spot" style="max-width:640px">
            <form method="get" style="display:grid;gap:10px">
                <label for="ref">{{ __('pasada.public_pages.verify.label') }}</label>
                <input id="ref" name="ref" type="text" inputmode="text" autocapitalize="characters" spellcheck="false" autocomplete="off" value="{{ old('ref', $reference) }}" required maxlength="24" pattern="[Tt][Kk][Tt]-[0-9]{8}-[0-9]+|[Rr][Cc][Tt]-[0-9]{8}-[0-9]+" title="{{ __('pasada.public_pages.verify.title_hint') }}" aria-describedby="ref-help{{ $errors->has('ref') ? ' ref-error' : '' }}" aria-invalid="{{ $errors->has('ref') ? 'true' : 'false' }}" placeholder="{{ __('pasada.public_pages.verify.placeholder') }}">
                <small id="ref-help">{{ __('pasada.public_pages.verify.format') }}</small>
                @error('ref')<p id="ref-error" class="pz-field-error" role="alert">{{ $message }}</p>@enderror
                <button class="pz-btn lg">{{ __('pasada.public_pages.verify.submit') }}</button>
            </form>
            @if($reference && ! $result)<p role="alert" style="margin-top:14px">{{ __('pasada.public_pages.verify.not_found') }}</p>@endif
            @if($result)
                <div class="pz-notice" style="margin-top:18px;padding:18px;border-radius:14px;background:var(--pz-red-soft)">
                    <div><span class="pz-tag">{{ $result['state'] }}</span><p style="margin-top:10px;color:var(--pz-text)">{{ $result['route'] }} &middot; {{ $result['date'] }}</p></div>
                </div>
            @endif
        </div>
    </section>
</x-pasada.layout>
