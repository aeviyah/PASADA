<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title' => 'PASADA', 'active' => null]));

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

foreach (array_filter((['title' => 'PASADA', 'active' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<!doctype html>
<html lang="<?php echo e(app()->getLocale() === 'fil' ? 'fil' : 'en'); ?>" class="no-js" data-theme="<?php echo e(auth()->user()?->theme_preference === 'light' || request()->cookie('pasada_theme') === 'light' ? 'light' : 'dark'); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="theme-color" content="#0B1524">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?><meta name="theme-url" content="<?php echo e(route('preferences.theme')); ?>"><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <title><?php echo e($title); ?> | PASADA</title>
    <link rel="icon" href="<?php echo e(asset('images/favicon.svg')); ?>">
    <script>
        window.PASADA_PREFS = {theme: <?php echo json_encode(auth()->user()?->theme_preference ?? (request()->cookie('pasada_theme') ?: 'dark'), 15, 512) ?>, url: <?php echo json_encode(auth()->check() ? route('preferences.theme') : null, 15, 512) ?>, token: <?php echo json_encode(csrf_token(), 15, 512) ?>};
    </script>
    <script src="<?php echo e(asset('js/pasada-prefs.js')); ?>"></script>
    <link rel="stylesheet" href="<?php echo e(asset('css/pasada-ui.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/pasada-rb.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/pasada-blue.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/pasada-glass.css')); ?>">
    <?php echo $__env->yieldPushContent('head'); ?>
</head>
<body class="psd-site">
    <a href="#main" class="pb-btn" style="position:absolute;left:-9999px" onfocus="this.style.left='8px'" onblur="this.style.left='-9999px'"><?php echo e(__('pasada.skip')); ?></a>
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
    <?php $here = request()->route()?->getName(); ?>
    <header class="pz-nav pz-glass">
        <a href="<?php echo e(route('home')); ?>" class="pz-brand"><img src="<?php echo e(asset('images/logo.svg')); ?>" alt="">PASADA</a>
        <nav class="pz-links" id="pz-links" aria-label="Main">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['public.station' => 'station', 'public.trips' => 'trips', 'public.routes' => 'routes', 'public.fleet' => 'fleet', 'public.track' => 'track', 'public.verify' => 'verify', 'public.help' => 'help']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r => $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route($r)); ?>" <?php if($here === $r): ?> aria-current="page" <?php endif; ?>><?php echo e(__('pasada.'.$k)); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </nav>
        <div class="pz-tools">
            <button type="button" class="pz-ico" data-theme-toggle title="<?php echo e(__('pasada.theme_toggle')); ?>" aria-label="<?php echo e(__('pasada.theme_toggle')); ?>">◐</button>
            <button type="button" class="pz-ico pz-hide-s" id="psd-motion" aria-pressed="false" data-pause="<?php echo e(__('pasada.pause')); ?>" data-resume="<?php echo e(__('pasada.resume')); ?>"><?php echo e(__('pasada.pause')); ?></button>
            <a class="pz-ico" href="<?php echo e(route('lang', app()->getLocale() === 'fil' ? 'en' : 'fil')); ?>" aria-label="<?php echo e(__('pasada.lang_toggle')); ?>" hreflang="<?php echo e(app()->getLocale() === 'fil' ? 'en' : 'fil'); ?>"><?php echo e(app()->getLocale() === 'fil' ? 'EN' : 'FIL'); ?></a>
            <a class="pz-btn" href="<?php echo e(url('/passenger/login')); ?>"><?php echo e(__('pasada.login')); ?></a>
            <button type="button" class="pz-ico pz-burger" id="pz-burger" aria-label="Menu" aria-expanded="false" aria-controls="pz-links">☰</button>
        </div>
    </header>
    <main id="main"><?php echo e($slot); ?></main>
    <footer><b>PASADA</b><?php echo e(__('pasada.footer')); ?><br><small style="letter-spacing:.08em;text-transform:none"><?php echo e(app()->getLocale() === 'fil' ? 'Checkpoint na iniulat ng driver ang mga posisyon, hindi GPS.' : 'Positions are driver-reported checkpoints, not GPS.'); ?></small></footer>
    <script src="<?php echo e(asset('js/pasada-site.js')); ?>" defer></script>
    <script src="<?php echo e(asset('js/pasada-fx.js')); ?>" defer></script>
    <script src="<?php echo e(asset('js/pasada-interactive.js')); ?>" defer></script>
    <script src="<?php echo e(asset('js/pasada-fx2.js')); ?>" defer></script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\pasada_db\resources\views/components/pasada/layout.blade.php ENDPATH**/ ?>