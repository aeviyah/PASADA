<?php if (isset($component)) { $__componentOriginal9532449f7a76425c5528ab90cc273c55 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9532449f7a76425c5528ab90cc273c55 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pasada.layout','data' => ['title' => 'Trips']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pasada.layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Trips']); ?>
    <section class="pz-sec" style="padding-top:40px">
        <div class="pz-head rv"><span class="pz-tag">Schedule</span><h2>Upcoming trips</h2><p>Mga biyaheng bukas para sa booking. Mag-sign in para mag-book.</p></div>
        <?php echo $__env->make('public.trip-table', ['trips' => $trips], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <p style="margin-top:20px"><a class="pz-btn lg" href="<?php echo e(url('/passenger/login')); ?>">Sign in to book</a></p>
    </section>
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
<?php /**PATH C:\xampp\htdocs\pasada_db\resources\views/public/trips.blade.php ENDPATH**/ ?>