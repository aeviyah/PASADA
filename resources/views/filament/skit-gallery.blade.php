@php
    $skits = $this->skits();
    $payload = $skits->map(function ($s) {
        $l = $s->look();
        return ['id' => $s->id, 'code' => $s->code, 'nick' => $l['nickname'] ?: '', 'fleet' => $s->fleet_number, 'capacity' => (int) $s->capacity,
            'status' => $s->status->getLabel(), 'lit' => $s->lightsOn(), 'model' => $s->model, 'config' => $l,
            'photos' => $s->photos->map(fn ($p) => route('trolley-photos.show', $p))->all()];
    })->values()->all();
    $labels = ['material' => 'Material', 'canopy' => 'Roof', 'seats' => 'Seats', 'headlight' => 'Headlight', 'taillight' => 'Tail light', 'wheels' => 'Wheels', 'tone' => 'Trim colour', 'paint' => 'Body colour'];
    $opts = \App\Services\AppearanceService::OPTIONS;
@endphp
<x-filament-panels::page>
<div x-data="skitStudio(@js(['skits' => $payload, 'options' => $opts, 'labels' => $labels, 'canEdit' => $this->canEdit()]))" class="space-y-6">

    {{-- moving showcase --}}
    <div class="sk-scene" aria-hidden="true">
        <svg class="sk-palm" style="left:6%" viewBox="0 0 60 150"><path d="M30 150C32 100 26 60 34 30" stroke="var(--pz-trunk)" stroke-width="6" fill="none" stroke-linecap="round"/><g fill="var(--nt-leaf)"><path d="M34 30C10 20 4 40 2 52C16 40 24 36 34 30z"/><path d="M34 30C58 18 60 40 58 52C46 40 40 36 34 30z"/><path d="M34 30C22 6 38 0 44 4C40 14 38 22 34 30z"/><path d="M34 30C30 10 14 8 10 12C20 18 26 24 34 30z"/></g></svg>
        <svg class="sk-palm" style="left:84%;transform:scale(.8);transform-origin:bottom" viewBox="0 0 60 150"><path d="M30 150C32 100 26 60 34 30" stroke="var(--pz-trunk)" stroke-width="6" fill="none" stroke-linecap="round"/><g fill="var(--nt-leaf-d)"><path d="M34 30C10 20 4 40 2 52C16 40 24 36 34 30z"/><path d="M34 30C58 18 60 40 58 52C46 40 40 36 34 30z"/><path d="M34 30C22 6 38 0 44 4C40 14 38 22 34 30z"/></g></svg>
        <template x-for="(s, i) in skits.slice(0, 3)" :key="s.id"><div class="sk-run" :style="'animation-delay:-' + (i * 5.3) + 's;bottom:' + (10 + i * 6) + 'px;width:' + (200 - i * 20) + 'px'" x-html="draw(s.config, s, true)"></div></template>
    </div>

    <div class="pz-fleet-tools" role="group" aria-label="Filter skits">
        <button type="button" :aria-pressed="filter === 'all'" @click="filter = 'all'">All skits</button>
        <template x-for="st in statuses" :key="st"><button type="button" :aria-pressed="filter === st" @click="filter = st" x-text="st"></button></template>
    </div>

    <div class="sk-gal">
        <template x-for="s in shown" :key="s.id">
            <button type="button" class="sk-card" :style="selId === s.id ? 'box-shadow:0 0 0 3px var(--nt-leaf)' : ''" @click="pick(s)" :aria-label="'Open ' + s.code">
                <div x-html="draw(s.id === selId ? cfg : s.config, s, false)"></div>
                <b x-text="s.nick || s.code"></b>
                <small x-text="s.code + ' · ' + s.capacity + ' seats · ' + s.status"></small>
            </button>
        </template>
        <p x-show="! shown.length" class="pz-empty">No skits to show yet.</p>
    </div>

    <section id="sk-detail" x-show="sel" x-cloak class="fi-section" style="padding:1.2rem">
        <template x-if="sel">
            <div class="sk-studio">
                <div class="sk-preview">
                    <div x-html="draw(cfg, sel, false)"></div>
                    <h3 style="margin:.4rem 0 0" x-text="cfg.nickname || sel.nick || sel.code"></h3>
                    <p style="margin:0;color:var(--gl-muted)" x-text="'Fleet ' + sel.fleet + ' · ' + sel.capacity + ' seats · ' + sel.status"></p>
                    <div class="pz-fleet-tools" style="justify-content:center">
                        <button type="button" @click="view360()">&#10227; 360&deg; view</button>
                        <button type="button" @click="reset()">Reset</button>
                    </div>
                    <div class="sk-sum"><template x-for="x in sum" :key="x.k"><span><i x-show="x.sw" :style="'background:' + x.sw"></i><span x-text="x.v"></span></span></template></div>
                    <h4 style="margin:1rem 0 0;text-align:left" class="sk-group">Quick styles</h4>
                    <div class="sk-presets"><template x-for="p in presets" :key="p.name"><button type="button" class="sk-preset" @click="preset(p)"><div x-html="draw(Object.assign({}, cfg, p.c), sel, false)"></div><b x-text="p.name"></b></button></template></div>
                    <div x-show="sel.photos.length" style="display:flex;gap:.5rem;flex-wrap:wrap;justify-content:center;margin-top:.6rem">
                        <template x-for="u in sel.photos" :key="u"><img :src="u" alt="Approved skit photo" loading="lazy" style="height:70px;border-radius:12px;border:1px solid var(--gl-edge)"></template>
                    </div>
                </div>
                <div>
                    <p style="margin:0 0 1rem;color:var(--gl-muted)" x-text="canEdit ? 'Change anything and watch the preview. Publish to make it the live look.' : 'Play with the colours and parts. This is only a preview and is not saved.'"></p>
                    <template x-for="(vals, key) in labels" :key="key">
                        <div class="sk-group"><h4 x-text="vals"></h4>
                            <div class="sk-chips">
                                <template x-for="(name, val) in options[key]" :key="val">
                                    <button type="button" class="sk-chip" :aria-pressed="cfg[key] === val" @click="set(key, val)">
                                        <i class="sk-sw" x-show="swatch(key, val)" :style="'background:' + swatch(key, val)"></i><span x-text="name"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </template>
                    <div class="sk-group"><h4>Nickname</h4><input class="sk-text" type="text" maxlength="20" pattern="[A-Za-z0-9 ]{0,20}" title="Use up to 20 letters, numbers, or spaces." autocomplete="off" x-model="cfg.nickname" placeholder="e.g. Palm Runner"></div>
                    <div class="sk-group"><h4>Decal text</h4><input class="sk-text" type="text" maxlength="20" pattern="[A-Za-z0-9 ]{0,20}" title="Use up to 20 letters, numbers, or spaces." autocomplete="off" x-model="cfg.decal" placeholder="Shown on the side"></div>
                    <template x-if="canEdit"><div>
                        <button type="button" class="pb-btn" :disabled="busy" @click="publish()"><span x-text="busy ? 'Publishing…' : 'Publish this look'"></span></button>
                        <p x-show="saved" x-text="saved" role="status" style="margin-top:.6rem"></p>
                    </div></template>
                </div>
            </div>
        </template>
    </section>
</div>
</x-filament-panels::page>
