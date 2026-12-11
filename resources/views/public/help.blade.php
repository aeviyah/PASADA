<x-pasada.layout :title="__('pasada.help')">
    <section class="pz-sec" style="padding-top:40px">
        <div class="pz-head rv"><span class="pz-tag">{{ __('pasada.public_pages.help.tag') }}</span><h2>{{ __('pasada.public_pages.help.title') }}</h2><p>{{ __('pasada.public_pages.help.lead') }}</p></div>
        <div class="pz-grid2">
            @foreach(__('pasada.public_pages.help.questions') as [$q, $a])
                <details class="pz-glass pz-spot rv" style="padding:20px 22px" @if($loop->first) open @endif>
                    <summary style="cursor:pointer;font-weight:800;font-size:1.05rem">{{ $q }}</summary>
                    <p style="margin:12px 0 0;color:var(--pz-mute);line-height:1.65">{{ $a }}</p>
                </details>
            @endforeach
        </div>
    </section>
</x-pasada.layout>
