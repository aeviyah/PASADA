<?php if (isset($component)) { $__componentOriginal9532449f7a76425c5528ab90cc273c55 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9532449f7a76425c5528ab90cc273c55 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pasada.layout','data' => ['title' => __('pasada.station')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pasada.layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('pasada.station'))]); ?>
    <section class="pz-sec" style="padding-top:40px">
        <div class="pz-head"><span class="pz-tag"><?php echo e(__('pasada.station')); ?></span><h1 style="margin:.2rem 0"><?php echo e(__('pasada.hall.title')); ?></h1><p><?php echo e(__('pasada.hall.lead')); ?></p></div>
        <?php if (isset($component)) { $__componentOriginalebb9cab2ac6685bfa936183db19909f8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalebb9cab2ac6685bfa936183db19909f8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pasada.live-display','data' => ['slides' => $slides]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pasada.live-display'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['slides' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($slides)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalebb9cab2ac6685bfa936183db19909f8)): ?>
<?php $attributes = $__attributesOriginalebb9cab2ac6685bfa936183db19909f8; ?>
<?php unset($__attributesOriginalebb9cab2ac6685bfa936183db19909f8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalebb9cab2ac6685bfa936183db19909f8)): ?>
<?php $component = $__componentOriginalebb9cab2ac6685bfa936183db19909f8; ?>
<?php unset($__componentOriginalebb9cab2ac6685bfa936183db19909f8); ?>
<?php endif; ?>
        <p><a class="pb-btn" href="<?php echo e(url('/passenger/trips')); ?>"><?php echo e(__('pasada.hall.book_this')); ?></a> <a class="pb-btn ghost" href="<?php echo e(route('public.fleet')); ?>"><?php echo e(__('pasada.fleet')); ?></a></p>
    </section>
    <script src="<?php echo e(asset('js/pasada-live-display.js')); ?>" defer></script>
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
<?php /**PATH C:\xampp\htdocs\pasada_db\resources\views/public/station.blade.php ENDPATH**/ ?>