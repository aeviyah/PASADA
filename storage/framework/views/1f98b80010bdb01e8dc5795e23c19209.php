<meta name="theme-color" content="#0B1524">
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<script>window.PASADA_PREFS = {theme: <?php echo json_encode(auth()->user()?->theme_preference ?? (request()->cookie('pasada_theme') ?: null), 15, 512) ?>, url: <?php echo json_encode(auth()->check() ? route('preferences.theme') : null, 15, 512) ?>, token: <?php echo json_encode(csrf_token(), 15, 512) ?>};</script>
<script src="<?php echo e(asset('js/pasada-prefs.js')); ?>"></script>
<link rel="stylesheet" href="<?php echo e(asset('css/pasada-ui.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/pasada-rb.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/pasada-blue.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/pasada-glass.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('vendor/leaflet/leaflet.css')); ?>">
<script src="<?php echo e(asset('vendor/leaflet/leaflet.js')); ?>" defer></script>
<script src="<?php echo e(asset('js/pasada-routemap.js')); ?>" defer></script>
<script src="<?php echo e(asset('js/pasada-fx2.js')); ?>" defer></script>
<script src="<?php echo e(asset('js/pasada-interactive.js')); ?>" defer></script>
<script src="<?php echo e(asset('js/pasada-skit.js')); ?>"></script>
<?php /**PATH C:\xampp\htdocs\pasada_db\resources\views/filament/hooks/head.blade.php ENDPATH**/ ?>