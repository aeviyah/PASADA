<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['slides' => [], 'compact' => false]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['slides' => [], 'compact' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $i18n = [
        'avail' => __('pasada.avail'), 'dir' => __('pasada.dir'), 'status' => __('pasada.status'),
        'from' => __('pasada.hall.from'), 'destination' => __('pasada.hall.destination'), 'direction' => __('pasada.hall.direction'),
        'driver' => __('pasada.hall.driver'), 'departs' => __('pasada.hall.departs'), 'trip_status' => __('pasada.hall.trip_status'),
        'capacity' => __('pasada.hall.capacity'), 'occupied' => __('pasada.hall.occupied'), 'slots' => __('pasada.hall.slots'),
        'pause' => __('pasada.hall.pause'), 'play' => __('pasada.hall.play'), 'sound_on' => __('pasada.hall.sound_on'),
        'sound_off' => __('pasada.hall.sound_off'), 'updated' => __('pasada.hall.updated'), 'offline' => __('pasada.hall.offline'),
    ];
?>
<section class="pb-ld" data-live-display data-src="<?php echo e(route('public.station.data')); ?>" data-initial='<?php echo json_encode($slides, 15, 512) ?>' data-i18n='<?php echo json_encode($i18n, 15, 512) ?>' aria-roledescription="carousel" aria-label="<?php echo e(__('pasada.hall.region')); ?>">
    <div class="pb-ld-stage">
        <div class="pb-ld-sky"></div><div class="pb-ld-skyline"></div>
        <div class="pb-ld-track"><div class="pb-ld-rail"></div><div class="pb-ld-ties"></div></div>
        <button type="button" class="pb-driver" data-driver aria-pressed="false" aria-label="Driver card. Tap to flip.">
            <span class="pb-driver-in">
                <span class="pb-driver-f"><span class="pb-driver-av" data-d-av>?</span><small><?php echo e(__('pasada.hall.driver')); ?></small><b data-d-name>&mdash;</b></span>
                <span class="pb-driver-b"><small>ID</small><b data-d-code>&mdash;</b><small data-d-skit></small><small data-d-route></small></span>
            </span>
        </button>
        <button type="button" class="pb-ld-trolley" data-zoom aria-label="Zoom in on this skit to see riders and open seats"><?php if (isset($component)) { $__componentOriginal176e5f8f8584d2cbf517e253ded332a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal176e5f8f8584d2cbf517e253ded332a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pasada.skit','data' => ['running' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pasada.skit'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['running' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal176e5f8f8584d2cbf517e253ded332a7)): ?>
<?php $attributes = $__attributesOriginal176e5f8f8584d2cbf517e253ded332a7; ?>
<?php unset($__attributesOriginal176e5f8f8584d2cbf517e253ded332a7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal176e5f8f8584d2cbf517e253ded332a7)): ?>
<?php $component = $__componentOriginal176e5f8f8584d2cbf517e253ded332a7; ?>
<?php unset($__componentOriginal176e5f8f8584d2cbf517e253ded332a7); ?>
<?php endif; ?></button>
        <span class="pb-ld-hint">Tap the skit to zoom &middot; tap the card to flip</span>
        <div class="pb-ld-panes" aria-live="off"></div>
        <div class="pb-ld-empty" <?php if(count($slides)): ?> hidden <?php endif; ?>><p><?php echo e(__('pasada.hall.none')); ?></p></div>
    </div>
    <div class="pb-ld-bar">
        <button type="button" class="pb-icon" data-nav="-1" aria-label="<?php echo e(__('pasada.hall.prev')); ?>">&larr;</button>
        <button type="button" class="pb-icon" data-nav="1" aria-label="<?php echo e(__('pasada.hall.next')); ?>">&rarr;</button>
        <div class="pb-ld-dots" role="group"></div>
        <span class="sp"></span>
        <button type="button" class="pb-btn ghost" data-play></button>
        <button type="button" class="pb-btn ghost" data-sound aria-pressed="false"></button>
    </div>
    <p class="pb-ld-note"><span data-stamp></span></p>
    <p class="sr-only" data-live role="status" aria-live="polite" style="position:absolute;left:-9999px"></p>
    <noscript><ul><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $slides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($s['skit']); ?> → <?php echo e($s['destination']); ?> · <?php echo e($s['available']); ?>/<?php echo e($s['capacity']); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></ul></noscript>
</section>
<?php /**PATH C:\xampp\htdocs\pasada_db\resources\views/components/pasada/live-display.blade.php ENDPATH**/ ?>