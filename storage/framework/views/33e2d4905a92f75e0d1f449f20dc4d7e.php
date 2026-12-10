<?php if (isset($component)) { $__componentOriginal9532449f7a76425c5528ab90cc273c55 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9532449f7a76425c5528ab90cc273c55 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pasada.layout','data' => ['title' => 'Fleet']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pasada.layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Fleet']); ?>
    <section class="pz-sec" style="padding-top:40px">
        <div class="pz-head rv"><span class="pz-tag">Fleet</span><h2><?php echo e(__('pasada.fleet_page.title')); ?></h2><p><?php echo e(__('pasada.fleet_page.lead')); ?></p></div>
        <div class="pz-fleet-tools" data-fleet-tools role="group" aria-label="Filter fleet">
            <button type="button" data-filter="all" aria-pressed="true">All</button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $trolleys->map(fn ($t) => $t->status->getLabel())->unique(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><button type="button" data-filter="<?php echo e($label); ?>" aria-pressed="false"><?php echo e($label); ?></button><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <button type="button" data-360>&#10227; 360&deg; view</button>
        </div>
        <div class="psd-rail" tabindex="0" aria-label="Skit rail">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $trolleys; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trolley): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <button type="button" class="psd-rail-item psd-glass"
                    data-code="<?php echo e($trolley->code); ?>" data-fleet="<?php echo e($trolley->fleet_number); ?>" data-model="<?php echo e($trolley->model); ?>"
                    data-capacity="<?php echo e($trolley->capacity); ?>" data-status="<?php echo e($trolley->status->getLabel()); ?>">
                    <?php if (isset($component)) { $__componentOriginal176e5f8f8584d2cbf517e253ded332a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal176e5f8f8584d2cbf517e253ded332a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pasada.skit','data' => ['config' => $trolley->liveAppearance?->config ?? [],'running' => $trolley->status->value === 'in_service','lights' => in_array($trolley->status->value, ['active', 'in_service']),'label' => $trolley->code]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pasada.skit'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['config' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($trolley->liveAppearance?->config ?? []),'running' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($trolley->status->value === 'in_service'),'lights' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(in_array($trolley->status->value, ['active', 'in_service'])),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($trolley->code)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal176e5f8f8584d2cbf517e253ded332a7)): ?>
<?php $attributes = $__attributesOriginal176e5f8f8584d2cbf517e253ded332a7; ?>
<?php unset($__attributesOriginal176e5f8f8584d2cbf517e253ded332a7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal176e5f8f8584d2cbf517e253ded332a7)): ?>
<?php $component = $__componentOriginal176e5f8f8584d2cbf517e253ded332a7; ?>
<?php unset($__componentOriginal176e5f8f8584d2cbf517e253ded332a7); ?>
<?php endif; ?>
                    <strong><?php echo e($trolley->code); ?></strong>
                    <span class="psd-badge"><?php echo e($trolley->status->getLabel()); ?></span>
                </button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="pz-empty">No skits yet.</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <p style="margin-top:14px"><button type="button" class="pz-btn ghost" data-rail="-1">&larr; <?php echo e(__('pasada.fleet_page.prev')); ?></button> <button type="button" class="pz-btn ghost" data-rail="1"><?php echo e(__('pasada.fleet_page.next_btn')); ?> &rarr;</button></p>
        <?php $fi = ['dir'=>__('pasada.dir'),'avail'=>__('pasada.avail'),'status_map'=>__('pasada.status')] + __('pasada.fleet_page'); ?>
        <section class="pb-card pb-fv" id="psd-info" aria-live="polite" hidden data-url="<?php echo e(route('public.fleet.vehicle', '__CODE__')); ?>" data-i18n='<?php echo json_encode($fi, 15, 512) ?>'>
            <div data-body></div>
            <span hidden data-field="code"></span><span hidden data-field="fleet"></span><span hidden data-field="model"></span><span hidden data-field="capacity"></span><span hidden data-field="status"></span>
            <p><a class="pb-btn" href="<?php echo e(route('public.trips')); ?>"><?php echo e(__('pasada.fleet_page.schedule')); ?></a> <a class="pb-btn ghost" href="<?php echo e(url('/passenger/trips')); ?>"><?php echo e(__('pasada.fleet_page.book')); ?></a></p>
        </section>
    </section>
    <?php $__env->startPush('head'); ?><link rel="stylesheet" href="<?php echo e(asset('vendor/leaflet/leaflet.css')); ?>"><?php $__env->stopPush(); ?>
    <script src="<?php echo e(asset('vendor/leaflet/leaflet.js')); ?>" defer></script>
    <script src="<?php echo e(asset('js/pasada-gallery.js')); ?>" defer></script>
    <script src="<?php echo e(asset('js/pasada-fleet.js')); ?>" defer></script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9532449f7a76425c5528ab90cc273c55)): ?>
<?php $attributes = $__attributesOriginal9532449f7a76425c5528ab90cc273c55; ?>
<?php unset($__attributesOriginal9532449f7a76425c5528ab90cc273c55); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9532449f7a76425c5528ab90cc273c55)): ?>
<?php $component = $__componentOriginal9532449f7a76425c5528ab90cc273c55; ?>
<?php unset($__componentOriginal9532449f7a76425c5528ab90cc273c55); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\pasada_db\resources\views/public/fleet.blade.php ENDPATH**/ ?>