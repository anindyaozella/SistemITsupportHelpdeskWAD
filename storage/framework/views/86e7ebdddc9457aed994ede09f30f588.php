<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>IT Support Helpdesk</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
</head>
<body>
<?php if(auth()->check()): ?>
<aside class="sidebar">
    <div class="brand"><div class="brand-logo">IT</div><div><b>HELPDESK</b><small>IT Support System</small></div></div>
    <nav>
        <a class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">🏠 Dashboard</a>
        <a class="<?php echo e(request()->routeIs('technicians.*') ? 'active' : ''); ?>" href="<?php echo e(route('technicians.index')); ?>">👨‍💻 Data Teknisi</a>
        <a class="<?php echo e(request()->routeIs('skills') ? 'active' : ''); ?>" href="<?php echo e(route('skills')); ?>">🛠️ Keahlian</a>
    </nav>
    <div class="admin"><b><?php echo e(auth()->user()->name); ?></b><small>Administrator</small>
        <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?><button>Logout</button></form>
    </div>
</aside>
<main>
    <?php if(session('success')): ?><div class="success"><?php echo e(session('success')); ?></div><?php endif; ?>
    <?php if($errors->any()): ?><div class="error"><?php echo e($errors->first()); ?></div><?php endif; ?>
    <?php echo $__env->yieldContent('content'); ?>
</main>
<?php else: ?>
    <?php echo $__env->yieldContent('content'); ?>
<?php endif; ?>
</body>
</html>
<?php /**PATH /Users/salsabilachelsea/Downloads/IT_Support_Helpdesk_Laravel/resources/views/layouts/app.blade.php ENDPATH**/ ?>