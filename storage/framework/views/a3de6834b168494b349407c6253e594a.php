<?php $portal = request()->is('driver*') ? 'driver' : (request()->is('admin*') ? 'admin' : 'passenger'); ?>
<div class="pb-auth-tools">
    <a href="<?php echo e(route('home')); ?>">&larr; <?php echo e(__('pasada.auth.back')); ?></a>
    <span>
        <button type="button" class="pb-icon" data-theme-toggle aria-label="<?php echo e(__('pasada.theme_toggle')); ?>">◐</button>
        <a class="pb-icon" style="display:inline-grid;place-items:center" href="<?php echo e(route('lang', app()->getLocale() === 'fil' ? 'en' : 'fil')); ?>" aria-label="<?php echo e(__('pasada.lang_toggle')); ?>"><?php echo e(app()->getLocale() === 'fil' ? 'EN' : 'FIL'); ?></a>
    </span>
</div>
<nav class="pb-roles" aria-label="<?php echo e(__('pasada.auth.choose_role')); ?>">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['passenger', 'driver', 'admin']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a class="pb-role" href="<?php echo e(url("/{$role}/login")); ?>" <?php if($portal === $role): ?> aria-current="true" <?php endif; ?>>
            <img src="<?php echo e(asset("img/roles/{$role}.svg")); ?>" alt="" width="72" height="72" loading="lazy">
            <span><?php echo e(__("pasada.auth.{$role}")); ?></span>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</nav>
<?php /**PATH C:\xampp\htdocs\pasada_db\resources\views/filament/hooks/login.blade.php ENDPATH**/ ?>