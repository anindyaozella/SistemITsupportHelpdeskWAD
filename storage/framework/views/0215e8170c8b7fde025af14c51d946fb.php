<?php $__env->startSection('content'); ?>
<div class="login">
    <div class="login-box">
        <div class="logo">IT</div>
        <h1>IT Support Helpdesk</h1>
        <p>Modul Teknisi / Support Staff</p>
        <form method="POST" action="<?php echo e(route('login')); ?>">
            <?php echo csrf_field(); ?>
            <label>Email</label>
            <input type="email" name="email" placeholder="Masukkan email" value="<?php echo e(old('email')); ?>" required>
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>
            <?php if($errors->any()): ?><p id="error"><?php echo e($errors->first()); ?></p><?php endif; ?>
            <button type="submit">Login</button>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/salsabilachelsea/Downloads/IT_Support_Helpdesk_Laravel/resources/views/auth/login.blade.php ENDPATH**/ ?>