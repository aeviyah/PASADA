
<?php
    $groups = $trips->groupBy(fn ($t) => $t->route?->name ?? 'Route')->sortKeys();
    $payload = fn ($trip) => [
        'ref' => $trip->reference, 'route' => $trip->route?->name, 'time' => $trip->departs_at->format('g:i A'),
        'departs' => $trip->departs_at->format('D, M j · g:i A'), 'skit' => $trip->trolley?->code, 'capacity' => (int) $trip->trolley?->capacity,
        'left' => max(0, (int) $trip->trolley?->capacity - (int) ($trip->seats_taken ?? 0)), 'status' => $trip->status?->getLabel(),
        'stations' => ($trip->route?->stations ?? collect())->map(fn ($s) => ['name' => $s->name, 'min' => $s->pivot->minutes_from_start])->values()->all(),
        'book' => url('/passenger/trips'),
    ];
?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($groups->isEmpty()): ?>
    <div class="pz-board pz-glass"><header><span>Departures</span><span><?php echo e(now()->format('D, M j')); ?></span></header><p class="pz-empty">No upcoming trips yet.</p></div>
<?php else: ?>
    <div class="pz-two">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name => $rows): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="pz-board pz-glass">
                <header><span><?php echo e($name); ?> <span class="n">&middot; <?php echo e($rows->count()); ?></span></span><span><?php echo e(now()->format('D, M j')); ?></span></header>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $left = max(0, (int) $trip->trolley?->capacity - (int) ($trip->seats_taken ?? 0)); ?>
                    <button type="button" class="pz-row" style="grid-template-columns:92px 1fr auto" data-pz-trip='<?php echo json_encode($payload($trip), 15, 512) ?>' aria-label="<?php echo e($name); ?> <?php echo e($trip->departs_at->format('g:i A')); ?>, details">
                        <span class="t"><?php echo e($trip->departs_at->format('H:i')); ?></span>
                        <span><strong><?php echo e($trip->reference); ?></strong><small><?php echo e($trip->departs_at->format('D, M d · g:i A')); ?></small></span>
                        <span class="pz-chip <?php echo e($left === 0 ? 'out' : ($left <= 3 ? 'low' : '')); ?>"><?php echo e($left ? $left.' seats left' : 'Full'); ?></span>
                    </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
    <p class="pz-hintline">Tap any departure to zoom in and see the seats.</p>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH C:\xampp\htdocs\pasada_db\resources\views/public/trip-table.blade.php ENDPATH**/ ?>