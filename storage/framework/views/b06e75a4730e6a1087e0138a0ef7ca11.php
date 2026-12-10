<!doctype html>
<html lang="<?php echo e(app()->getLocale() === 'fil' ? 'fil' : 'en'); ?>" data-theme="<?php echo e(auth()->user()?->theme_preference === 'light' || request()->cookie('pasada_theme') === 'light' ? 'light' : 'dark'); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Welcome | PASADA</title>
    <link rel="icon" href="<?php echo e(asset('images/favicon.svg')); ?>">
    <script>window.PASADA_PREFS = {theme: <?php echo json_encode(auth()->user()?->theme_preference ?? (request()->cookie('pasada_theme') ?: 'dark'), 15, 512) ?>, url: null, token: ''};</script>
    <script src="<?php echo e(asset('js/pasada-prefs.js')); ?>"></script>
    <link rel="stylesheet" href="<?php echo e(asset('css/pasada-ui.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/pasada-rb.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/pasada-blue.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/pasada-glass.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/pasada-welcome.css')); ?>">
</head>
<body class="psd-site wl-body">
<?php if (isset($component)) { $__componentOriginaladef3814b1d520f1f9c9426e85314839 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaladef3814b1d520f1f9c9426e85314839 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pasada.scene','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pasada.scene'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaladef3814b1d520f1f9c9426e85314839)): ?>
<?php $attributes = $__attributesOriginaladef3814b1d520f1f9c9426e85314839; ?>
<?php unset($__attributesOriginaladef3814b1d520f1f9c9426e85314839); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaladef3814b1d520f1f9c9426e85314839)): ?>
<?php $component = $__componentOriginaladef3814b1d520f1f9c9426e85314839; ?>
<?php unset($__componentOriginaladef3814b1d520f1f9c9426e85314839); ?>
<?php endif; ?>


<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>
    <symbol id="chibi" viewBox="0 0 40 64">
        <g class="arm l"><rect x="3" y="34" width="7" height="16" rx="3.5" fill="#FFD9B8"/></g>
        <g class="arm r"><rect x="30" y="34" width="7" height="16" rx="3.5" fill="#FFD9B8"/></g>
        <rect x="9" y="34" width="22" height="22" rx="8" fill="var(--shirt,#E2674A)"/>
        <rect x="11" y="52" width="7" height="10" rx="3" fill="#35506B"/><rect x="22" y="52" width="7" height="10" rx="3" fill="#35506B"/>
        <circle cx="20" cy="20" r="14" fill="#FFD9B8"/>
        <path d="M6 18C6 6 16 3 21 3c9 0 14 6 13 15-3-6-8-8-14-8S9 12 6 18z" fill="var(--hair,#2B1B12)"/>
        <ellipse cx="20" cy="5" rx="17" ry="4" fill="#D9B060" stroke="#8B5E3C" stroke-width="1.2"/>
        <circle cx="14.5" cy="21" r="2.2" fill="#1B1B22"/><circle cx="25.5" cy="21" r="2.2" fill="#1B1B22"/>
        <circle cx="15.2" cy="20.2" r=".8" fill="#fff"/><circle cx="26.2" cy="20.2" r=".8" fill="#fff"/>
        <circle cx="10.5" cy="26" r="2.6" fill="#FF9AA2" opacity=".6"/><circle cx="29.5" cy="26" r="2.6" fill="#FF9AA2" opacity=".6"/>
        <path d="M16.5 27c1.8 2.2 5.2 2.2 7 0" stroke="#7A3B2E" stroke-width="1.5" fill="none" stroke-linecap="round"/>
    </symbol>
</defs></svg>

<main class="wl" data-welcome data-portal="<?php echo e(route('home')); ?>">
    <header class="wl-hero">
        <div class="wl-logo"><span class="ring"></span><img src="<?php echo e(asset('images/logo.svg')); ?>" alt="PASADA logo" width="96" height="96"></div>
        <h1 class="wl-title" aria-label="PASADA"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = str_split('PASADA'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $ch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span style="--i:<?php echo e($i); ?>"><?php echo e($ch); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></h1>
        <p class="wl-tag"><?php echo e($welcome['tagline']); ?></p>
        <p class="wl-org"><?php echo e($welcome['org']); ?></p>
    </header>

    <section class="wl-cards" aria-label="About PASADA">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $welcome['cards']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <button type="button" class="wl-card" style="--i:<?php echo e($i); ?>" aria-pressed="false">
                <span class="in">
                    <span class="f"><b class="ic" aria-hidden="true"><?php echo e($card['icon']); ?></b><strong><?php echo e($card['title']); ?></strong><small>Tap to flip</small></span>
                    <span class="b"><strong><?php echo e($card['title']); ?></strong><span><?php echo e($card['text']); ?></span></span>
                </span>
            </button>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </section>

    <div class="wl-cta">
        <button type="button" class="pb-btn wl-enter" data-enter>Enter the station &rarr;</button>
        <a class="wl-skip" href="<?php echo e(route('home')); ?>">Skip intro</a>
        <small>Click the button, press Enter, scroll or swipe up</small>
    </div>

    
    <div class="wl-track" aria-hidden="true">
        <?php
            $looks = [
                ['--d' => '22s', '--delay' => '-3s', 'cfg' => ['paint' => 'leaf', 'tone' => 'leaf', 'canopy' => 'curved', 'material' => 'bamboo'], 'riders' => [['#E2674A', '#2B1B12'], ['#3DA5C7', '#5A3A22'], ['#F2BA4B', '#1B1B22']]],
                ['--d' => '30s', '--delay' => '-15s', 'cfg' => ['paint' => 'coral', 'tone' => 'coral', 'canopy' => 'flat', 'material' => 'bamboo'], 'riders' => [['#4FA36B', '#1B1B22'], ['#E2674A', '#5A3A22']]],
            ];
        ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $looks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $look): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="wl-skit <?php echo e($k === 0 ? 'lead' : ''); ?>" style="--d:<?php echo e($look['--d']); ?>;--delay:<?php echo e($look['--delay']); ?>">
                <?php if (isset($component)) { $__componentOriginal176e5f8f8584d2cbf517e253ded332a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal176e5f8f8584d2cbf517e253ded332a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pasada.skit','data' => ['config' => $look['cfg'],'running' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pasada.skit'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['config' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($look['cfg']),'running' => true]); ?>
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
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $look['riders']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r => [$shirt, $hair]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button type="button" class="wl-rider" tabindex="-1" style="--shirt:<?php echo e($shirt); ?>;--hair:<?php echo e($hair); ?>;left:<?php echo e(18 + $r * 22); ?>%;--w:<?php echo e($r * .35); ?>s" data-chibi aria-hidden="true">
                        <svg viewBox="0 0 40 64"><use href="#chibi"/></svg>
                    </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <div class="wl-rails"></div>
    </div>
    <div class="wl-bubble" data-bubble hidden></div>
</main>

<div class="wl-valance" aria-hidden="true"></div>
<div class="wl-curtain l" aria-hidden="true"></div><div class="wl-curtain r" aria-hidden="true"></div>
<div class="wl-tie l" aria-hidden="true"><i></i><b></b></div><div class="wl-tie r" aria-hidden="true"><i></i><b></b></div>
<div class="wl-flash"></div>
<script src="<?php echo e(asset('js/pasada-welcome.js')); ?>" defer></script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\pasada_db\resources\views/public/welcome.blade.php ENDPATH**/ ?>