<div style="display:flex;gap:.4rem;align-items:center;margin-inline-end:.5rem">
    <a class="pb-icon" style="display:inline-grid;place-items:center" href="{{ route('lang', app()->getLocale() === 'fil' ? 'en' : 'fil') }}" aria-label="{{ __('pasada.lang_toggle') }}" title="{{ __('pasada.lang_toggle') }}">{{ app()->getLocale() === 'fil' ? 'EN' : 'FIL' }}</a>
</div>
