@php
    $skit = $this->trolley();
    $labels = ['material' => 'Material', 'canopy' => 'Roof', 'seats' => 'Seats', 'headlight' => 'Headlight', 'taillight' => 'Tail light', 'wheels' => 'Wheels', 'tone' => 'Trim colour', 'paint' => 'Body colour'];
@endphp
<x-filament-panels::page>
@if(! $skit)
    <x-filament::section>No skit is assigned to you yet.</x-filament::section>
@else
<div x-data="skitEditor(@js(['config' => $this->look(), 'options' => \App\Services\AppearanceService::OPTIONS, 'labels' => $labels, 'code' => $skit->code, 'fleet' => $skit->fleet_number, 'capacity' => (int) $skit->capacity, 'lit' => $skit->lightsOn()]))" class="space-y-6">
    <section class="fi-section" style="padding:1.2rem">
        <div class="sk-studio">
            <div class="sk-preview">
                <div x-html="draw(cfg)"></div>
                <h3 style="margin:.4rem 0 0" x-text="cfg.nickname || code"></h3>
                <p style="margin:0;color:var(--gl-muted)" x-text="'Fleet ' + fleet + ' · ' + capacity + ' seats'"></p>
                <div class="pz-fleet-tools" style="justify-content:center">
                    <button type="button" @click="view360()">&#10227; 360&deg; view</button>
                    <button type="button" @click="reset()">Reset</button>
                </div>
                <div class="sk-sum"><template x-for="x in sum" :key="x.k"><span><i x-show="x.sw" :style="'background:' + x.sw"></i><span x-text="x.v"></span></span></template></div>
                <h4 class="sk-group" style="margin:1rem 0 0;text-align:left">Quick styles</h4>
                <div class="sk-presets"><template x-for="p in presets" :key="p.name"><button type="button" class="sk-preset" @click="preset(p)"><div x-html="draw(Object.assign({}, cfg, p.c))"></div><b x-text="p.name"></b></button></template></div>
                <small style="color:var(--gl-muted);display:block;margin-top:.8rem">Live preview. Plate, capacity and status are admin-only.</small>
            </div>
            <div>
                <p style="margin:0 0 1rem;color:var(--gl-muted)">Tap the options to change your skit. The admin approves it before everyone sees it.</p>
                <template x-for="(title, key) in labels" :key="key">
                    <div class="sk-group"><h4 x-text="title"></h4>
                        <div class="sk-chips"><template x-for="(name, val) in options[key]" :key="val">
                            <button type="button" class="sk-chip" :aria-pressed="cfg[key] === val" @click="set(key, val)"><i class="sk-sw" x-show="swatch(key, val)" :style="'background:' + swatch(key, val)"></i><span x-text="name"></span></button>
                        </template></div>
                    </div>
                </template>
                <div class="sk-group"><h4>Nickname</h4><input class="sk-text" type="text" maxlength="20" pattern="[A-Za-z0-9 ]{0,20}" title="Use up to 20 letters, numbers, or spaces." autocomplete="off" x-model="cfg.nickname" placeholder="e.g. Palm Runner"></div>
                <div class="sk-group"><h4>Decal text (letters, numbers, spaces)</h4><input class="sk-text" type="text" maxlength="20" pattern="[A-Za-z0-9 ]{0,20}" title="Use up to 20 letters, numbers, or spaces." autocomplete="off" x-model="cfg.decal" placeholder="Shown on the side"></div>
                <div class="sk-group"><h4>Photos (optional)</h4>{{ $this->form }}</div>
                <div style="display:flex;gap:.6rem;flex-wrap:wrap">
                    <button type="button" class="fi-btn" :disabled="busy" @click="send(false)" style="padding:.55rem 1.1rem;border-radius:12px;font-weight:700;border:1px solid var(--gl-edge);background:var(--gl-card)">Save draft</button>
                    <button type="button" class="fi-btn fi-color-primary" :disabled="busy" @click="send(true)" style="padding:.55rem 1.1rem;border-radius:12px;font-weight:700;border:0;background:linear-gradient(135deg,var(--nt-leaf),var(--nt-sea));color:#fff"><span x-text="busy ? 'Sending…' : 'Submit for approval'"></span></button>
                </div>
                <p x-show="msg" x-text="msg" role="status" aria-live="polite" style="margin-top:.7rem"></p>
            </div>
        </div>
    </section>
    <section class="fi-section" style="padding:1rem 1.2rem">
        <h4 class="sk-group" style="margin:0 0 .5rem">Recent versions</h4>
        @forelse($this->versions() as $v)
            <p style="margin:.2rem 0">Version {{ $v->version }}: <strong>{{ $v->status->getLabel() }}</strong> {{ $v->reason }}</p>
        @empty
            <p style="margin:0;color:var(--gl-muted)">No saved versions yet.</p>
        @endforelse
    </section>
</div>
@endif
</x-filament-panels::page>
