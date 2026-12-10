<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['trips' => [], 'title' => 'Live route map', 'description' => 'Route stops and reported skit checkpoints']));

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

foreach (array_filter((['trips' => [], 'title' => 'Live route map', 'description' => 'Route stops and reported skit checkpoints']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php ($mapId = 'psd-map-'.\Illuminate\Support\Str::uuid()); ?>
<div class="psd-map-wrap">
<section class="psd-map-card">
    <div class="psd-map-heading"><div><h2><?php echo e($title); ?></h2><p><?php echo e($description); ?></p></div><span class="psd-map-live"><i></i> Checkpoint-based</span></div>
    <div wire:ignore id="<?php echo e($mapId); ?>" class="psd-route-map" data-trips="<?php echo e(json_encode($trips, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG)); ?>"></div>
    <p class="psd-map-note">Route Preview: markers use station coordinates saved by the admin. Skit positions update when drivers report checkpoints; this is not continuous GPS tracking.</p>
</section>

</div>
<?php /**PATH C:\xampp\htdocs\pasada_db\resources\views/components/pasada/route-map.blade.php ENDPATH**/ ?>