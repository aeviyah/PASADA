<?php if (isset($component)) { $__componentOriginalb525200bfa976483b4eaa0b7685c6e24 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb525200bfa976483b4eaa0b7685c6e24 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament-widgets::components.widget','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament-widgets::widget'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
  <?php if (isset($component)) { $__componentOriginalee08b1367eba38734199cf7829b1d1e9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalee08b1367eba38734199cf7829b1d1e9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.section.index','data' => ['heading' => 'Rail Depot Control Room','icon' => 'heroicon-o-building-office-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['heading' => 'Rail Depot Control Room','icon' => 'heroicon-o-building-office-2']); ?>
    <div x-data="{ sel: null, go(d) { $refs.rail.scrollBy({ left: d * 260, behavior: 'smooth' }) } }">
      <div style="display:flex;gap:.5rem;justify-content:flex-end;margin-bottom:.5rem">
        <button type="button" class="dp-arrow" @click="go(-1)" aria-label="Previous skits">&#9664;</button>
        <button type="button" class="dp-arrow" @click="go(1)" aria-label="Next skits">&#9654;</button>
      </div>
      <div x-ref="rail" class="dp-rail" tabindex="0" aria-label="All skits, scroll sideways">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $skits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php $look = $s->look(); $on = in_array($s->status, [\App\Enums\TrolleyStatus::Active, \App\Enums\TrolleyStatus::InService], true); ?>
          <button type="button" class="dp-item" :class="sel === <?php echo e($s->id); ?> && 'is-sel'" @click="sel = sel === <?php echo e($s->id); ?> ? null : <?php echo e($s->id); ?>" style="<?php echo e($on ? '' : 'opacity:.6'); ?>">
            <?php if (isset($component)) { $__componentOriginal176e5f8f8584d2cbf517e253ded332a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal176e5f8f8584d2cbf517e253ded332a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pasada.skit','data' => ['config' => $look,'lights' => $on,'running' => $on,'label' => $s->code]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pasada.skit'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['config' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($look),'lights' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($on),'running' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($on),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($s->code)]); ?>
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
            <b><?php echo e($s->code); ?></b><span class="dp-badge"><?php echo e($s->status->getLabel()); ?></span>
          </button>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
      </div>
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $skits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div x-show="sel === <?php echo e($s->id); ?>" x-cloak class="dp-info">
          <b><?php echo e($s->code); ?></b> &middot; plate <?php echo e($s->plate); ?> &middot; <?php echo e($s->capacity); ?> seats &middot; trips today: <?php echo e($s->trips_today); ?> &middot; driver: <?php echo e($s->driver?->code ?? 'unassigned'); ?>

        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
   <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalee08b1367eba38734199cf7829b1d1e9)): ?>
<?php $attributes = $__attributesOriginalee08b1367eba38734199cf7829b1d1e9; ?>
<?php unset($__attributesOriginalee08b1367eba38734199cf7829b1d1e9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalee08b1367eba38734199cf7829b1d1e9)): ?>
<?php $component = $__componentOriginalee08b1367eba38734199cf7829b1d1e9; ?>
<?php unset($__componentOriginalee08b1367eba38734199cf7829b1d1e9); ?>
<?php endif; ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb525200bfa976483b4eaa0b7685c6e24)): ?>
<?php $attributes = $__attributesOriginalb525200bfa976483b4eaa0b7685c6e24; ?>
<?php unset($__attributesOriginalb525200bfa976483b4eaa0b7685c6e24); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb525200bfa976483b4eaa0b7685c6e24)): ?>
<?php $component = $__componentOriginalb525200bfa976483b4eaa0b7685c6e24; ?>
<?php unset($__componentOriginalb525200bfa976483b4eaa0b7685c6e24); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\pasada_db\resources\views/filament/admin/depot.blade.php ENDPATH**/ ?>