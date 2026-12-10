<?php if (isset($component)) { $__componentOriginal9532449f7a76425c5528ab90cc273c55 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9532449f7a76425c5528ab90cc273c55 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pasada.layout','data' => ['title' => 'Help']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pasada.layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Help']); ?>
    <section class="pz-sec" style="padding-top:40px">
        <div class="pz-head rv"><span class="pz-tag">FAQ</span><h2>Help</h2><p>Mga madalas itanong. Para sa iba pa, gamitin ang chat assistant sa kanang ibaba.</p></div>
        <div class="pz-grid2">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                ['How do I book?', 'Register in the passenger portal, open Available Trips and press Book. Pay at the station to confirm.'],
                ['How do I board?', 'Show your QR ticket to the driver. Each ticket works once.'],
                ['Is tracking by GPS?', 'No. Positions are checkpoints reported by the driver.'],
                ['Can I cancel?', 'Unpaid bookings can be cancelled before the cancellation window closes. For paid bookings, visit the station office.'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$q, $a]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <details class="pz-glass pz-spot rv" style="padding:20px 22px" <?php if($loop->first): ?> open <?php endif; ?>>
                    <summary style="cursor:pointer;font-weight:800;font-size:1.05rem"><?php echo e($q); ?></summary>
                    <p style="margin:12px 0 0;color:var(--pz-mute);line-height:1.65"><?php echo e($a); ?></p>
                </details>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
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
<?php /**PATH C:\xampp\htdocs\pasada_db\resources\views/public/help.blade.php ENDPATH**/ ?>