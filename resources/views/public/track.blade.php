<x-pasada.layout :title="__('pasada.track')">
    <section class="pz-sec" style="padding-top:40px">
        <div class="pz-head rv"><span class="pz-tag">{{ __('pasada.public_pages.track.tag') }}</span><h2>{{ __('pasada.public_pages.track.title') }}</h2><p>{{ __('pasada.public_pages.track.lead') }}</p></div>
        <div class="psd-glass pz-spot" style="max-width:640px">
            <form method="get" style="display:grid;gap:10px">
                <label for="ref">{{ __('pasada.public_pages.track.label') }}</label>
                <input id="ref" name="ref" type="text" inputmode="text" autocapitalize="characters" spellcheck="false" autocomplete="off" value="{{ old('ref', $reference) }}" required maxlength="24" pattern="[Bb][Kk][Gg]-[0-9]{8}-[0-9]+|[Tt][Rr][Pp]-[0-9]{8}-[0-9]+" title="{{ __('pasada.public_pages.track.title_hint') }}" aria-describedby="ref-help{{ $errors->has('ref') ? ' ref-error' : '' }}" aria-invalid="{{ $errors->has('ref') ? 'true' : 'false' }}" placeholder="{{ __('pasada.public_pages.track.placeholder') }}">
                <small id="ref-help">{{ __('pasada.public_pages.track.format') }}</small>
                @error('ref')<p id="ref-error" class="pz-field-error" role="alert">{{ $message }}</p>@enderror
                <button class="pz-btn lg">{{ __('pasada.public_pages.track.submit') }}</button>
            </form>
            @if($reference && ! $record)<p role="alert" style="margin-top:14px">{{ __('pasada.public_pages.track.not_found') }}</p>@endif
            @if($record)
                <p style="margin-top:18px"><span class="psd-badge">{{ $record->status->getLabel() }}</span></p>
                <div class="pz-line" style="margin:34px 0 18px"><i style="animation-duration:6s"></i><div class="pz-st"><b></b><span>{{ __('pasada.public_pages.track.start') }}</span></div><div class="pz-st"><b></b><span>{{ __('pasada.public_pages.track.en_route') }}</span></div><div class="pz-st"><b></b><span>{{ __('pasada.public_pages.track.arrive') }}</span></div></div>
                <ul class="pz-tracking-history" style="list-style:none;padding:0;margin:0;display:grid;gap:8px">
                    @foreach($record->histories as $history)
                        <li class="pz-tracking-event">{{ $history->created_at->translatedFormat('M d, g:i A') }}: <strong>{{ ucwords(str_replace('_', ' ', $history->status)) }}</strong></li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>
</x-pasada.layout>
