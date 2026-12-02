<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'QueueFlow - Sistem Antrian Pasien'); ?></title>
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-inner">
            <div>
                <a href="<?php echo e(route('home')); ?>" class="brand">QueueFlow</a>
                <span class="brand-subtitle">Sistem Antrian Pasien Rumah Sakit</span>
            </div>

            <div class="nav-actions">
                <?php echo $__env->yieldContent('nav-actions'); ?>
            </div>
        </div>
    </nav>

    <main class="container">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\LaravelProject\queueflow\resources\views/layouts/app.blade.php ENDPATH**/ ?>