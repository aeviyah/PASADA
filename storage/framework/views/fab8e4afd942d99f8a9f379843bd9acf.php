<?php
    $skit = $this->trolley();
    $labels = ['material' => 'Material', 'canopy' => 'Roof', 'seats' => 'Seats', 'headlight' => 'Headlight', 'taillight' => 'Tail light', 'wheels' => 'Wheels', 'tone' => 'Trim colour', 'paint' => 'Body colour'];
?>
<?php if (isset($component)) { $__componentOriginal166a02a7c5ef5a9331faf66fa665c256 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal166a02a7c5ef5a9331faf66fa665c256 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament-panels::components.page.index','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament-panels::page'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! $skit): ?>
    <?php if (isset($component)) { $__componentOriginalee08b1367eba38734199cf7829b1d1e9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalee08b1367eba38734199cf7829b1d1e9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.section.index','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>No skit is assigned to you yet. <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalee08b1367eba38734199cf7829b1d1e9)): ?>
<?php $attributes = $__attributesOriginalee08b1367eba38734199cf7829b1d1e9; ?>
<?php unset($__attributesOriginalee08b1367eba38734199cf7829b1d1e9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalee08b1367eba38734199cf7829b1d1e9)): ?>
<?php $component = $__componentOriginalee08b1367eba38734199cf7829b1d1e9; ?>
<?php unset($__componentOriginalee08b1367eba38734199cf7829b1d1e9); ?>
<?php endif; ?>
<?php else: ?>
<div x-data="skitEditor(<?php echo \Illuminate\Support\Js::from(['config' => $this->look(), 'options' => \App\Services\AppearanceService::OPTIONS, 'labels' => $labels, 'code' => $skit->code, 'fleet' => $skit->fleet_number, 'capacity' => (int) $skit->capacity, 'lit' => $skit->lightsOn()])->toHtml() ?>)" class="space-y-6">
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
                <div class="sk-group"><h4>Nickname</h4><input class="sk-text" maxlength="20" x-model="cfg.nickname" placeholder="e.g. Palm Runner"></div>
                <div class="sk-group"><h4>Decal text (letters, numbers, spaces)</h4><input class="sk-text" maxlength="20" x-model="cfg.decal" placeholder="Shown on the side"></div>
                <div class="sk-group"><h4>Photos (optional)</h4><?php echo e($this->form); ?></div>
                <div style="display:flex;gap:.6rem;flex-wrap:wrap">
                    <button type="button" class="fi-btn" :disabled="busy" @click="send(false)" style="padding:.55rem 1.1rem;border-radius:12px;font-weight:700;border:1px solid var(--gl-edge);background:var(--gl-card)">Save draft</button>
                    <button type="button" class="fi-btn fi-color-primary" :disabled="busy" @click="send(true)" style="padding:.55rem 1.1rem;border-radius:12px;font-weight:700;border:0;background:linear-gradient(135deg,var(--nt-leaf),var(--nt-sea));color:#fff"><span x-text="busy ? 'Sending…' : 'Submit for approval'"></span></button>
                </div>
                <p x-show="msg" x-text="msg" role="status" style="margin-top:.7rem"></p>
            </div>
        </div>
    </section>
    <section class="fi-section" style="padding:1rem 1.2rem">
        <h4 class="sk-group" style="margin:0 0 .5rem">Recent versions</h4>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $this->versions(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <p style="margin:.2rem 0">Version <?php echo e($v->version); ?>: <strong><?php echo e($v->status->getLabel()); ?></strong> <?php echo e($v->reason); ?></p>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p style="margin:0;color:var(--gl-muted)">No saved versions yet.</p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </section>
</div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal166a02a7c5ef5a9331faf66fa665c256)): ?>
<?php $attributes = $__attributesOriginal166a02a7c5ef5a9331faf66fa665c256; ?>
<?php unset($__attributesOriginal166a02a7c5ef5a9331faf66fa665c256); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal166a02a7c5ef5a9331faf66fa665c256)): ?>
<?php $component = $__componentOriginal166a02a7c5ef5a9331faf66fa665c256; ?>
<?php unset($__componentOriginal166a02a7c5ef5a9331faf66fa665c256); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\pasada_db\resources\views/filament/driver/customizer.blade.php ENDPATH**/ ?>