<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['config' => [], 'running' => false, 'lights' => true, 'label' => 'Rail skit']));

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

foreach (array_filter((['config' => [], 'running' => false, 'lights' => true, 'label' => 'Rail skit']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $c = array_merge(\App\Services\AppearanceService::DEFAULTS, $config);
    $paint = ['leaf' => '#4FA36B', 'ocean' => '#3DA5C7', 'coral' => '#E2674A', 'sun' => '#F2BA4B', 'night' => '#1E2A44'][$c['paint'] ?? 'natural'] ?? null;
    $bodyFill = $paint ?? (['bamboo' => '#B98A4E', 'wood' => '#7A4E2E', 'steel' => '#2B3441'][$c['material'] ?? 'bamboo'] ?? '#B98A4E');
    $tone = ['silver' => '#547FAF', 'graphite' => '#294B75', 'white' => '#F6F4F4', 'gold' => '#E0A93B', 'leaf' => '#3F9160', 'coral' => '#D9593B'][$c['tone']] ?? '#547FAF';
?>
<svg <?php echo e($attributes->class(['psd-skit', 'is-running' => $running, 'is-lit' => $lights])); ?> viewBox="0 0 320 190" role="img" aria-label="<?php echo e($label); ?>">
    <g class="psd-ties" stroke="#3a3a40" stroke-width="6">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($x = -40; $x <= 360; $x += 32): ?><line x1="<?php echo e($x); ?>" y1="172" x2="<?php echo e($x - 8); ?>" y2="184"/><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </g>
    <line x1="0" y1="170" x2="320" y2="170" stroke="#547FAF" stroke-width="4"/>
    <g class="psd-body">
        <polygon class="psd-beam" points="268,112 320,88 320,150" fill="#FFFFFF"/>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($c['canopy'] !== 'none'): ?>
            <path d="M70 100V45M250 100V45" stroke="<?php echo e($tone); ?>" stroke-width="5"/>
            <path d="<?php echo e($c['canopy'] === 'curved' ? 'M55 50Q160 8 265 50Z' : 'M55 38H265V50H55Z'); ?>" fill="<?php echo e($tone); ?>"/>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($c['seats'] === 'front'): ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [95, 145, 195]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><path d="M<?php echo e($x); ?> 112V78M<?php echo e($x); ?> 100h22" stroke="<?php echo e($tone); ?>" stroke-width="7" fill="none"/><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php else: ?>
            <path d="M85 98h150M95 98v14M225 98v14" stroke="<?php echo e($tone); ?>" stroke-width="8" fill="none"/>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <rect x="50" y="112" width="220" height="22" rx="4" fill="<?php echo e($bodyFill); ?>" stroke="<?php echo e($tone); ?>" stroke-width="3"/>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($c['body'] ?? 'none') === 'bamboo'): ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = range(70, 250, 30); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><line x1="<?php echo e($x); ?>" y1="114" x2="<?php echo e($x); ?>" y2="132" stroke="<?php echo e($tone); ?>" stroke-width="2"/><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php elseif(($c['body'] ?? 'none') === 'wood'): ?>
            <path d="M54 119h212M54 127h212" stroke="<?php echo e($tone); ?>" stroke-width="1.5"/>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($c['decal'] !== ''): ?><text x="160" y="128" text-anchor="middle" font-size="13" font-weight="700" fill="#FFFFFF"><?php echo e($c['decal']); ?></text><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <circle class="psd-lamp" cx="268" cy="118" r="6" fill="#FFFFFF"/>
        <circle class="psd-lamp" cx="52" cy="118" r="4" fill="#547FAF"/>
    </g>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [90, 230]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <g class="psd-wheel" style="transform-origin: <?php echo e($x); ?>px 150px">
            <circle cx="<?php echo e($x); ?>" cy="150" r="18" fill="<?php echo e($c['wheels'] === 'solid' ? '#3a3a40' : '#0A0A0B'); ?>" stroke="#547FAF" stroke-width="4"/>
            <path d="M<?php echo e($x - 18); ?> 150h36M<?php echo e($x); ?> 132v36" stroke="#F6F4F4" stroke-width="2"/>
        </g>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</svg>
<?php /**PATH C:\xampp\htdocs\pasada_db\resources\views/components/pasada/skit.blade.php ENDPATH**/ ?>