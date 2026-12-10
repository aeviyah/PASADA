<details class="psd-lo">
    <summary><?php echo e(__('pasada.logout_others')); ?></summary>
    <form method="POST" action="<?php echo e(route('logout.others')); ?>">
        <?php echo csrf_field(); ?>
        <input type="password" name="password" required autocomplete="current-password" placeholder="<?php echo e(__('pasada.password')); ?>" class="psd-input">
        <button type="submit" class="psd-btn"><?php echo e(__('pasada.confirm')); ?></button>
    </form>
</details>
<?php /**PATH C:\xampp\htdocs\pasada_db\resources\views/partials/logout-others.blade.php ENDPATH**/ ?>