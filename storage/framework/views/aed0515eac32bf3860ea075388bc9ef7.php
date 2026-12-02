<?php $__env->startSection('title', 'Login Admin - QueueFlow'); ?>

<?php $__env->startSection('nav-actions'); ?>
    <a href="<?php echo e(route('home')); ?>" class="nav-link">Halaman Antrian</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="login-wrapper">
        <div class="card">
            <h1 class="card-title">Login Admin QueueFlow</h1>
            <p class="page-desc" style="margin-bottom: 16px;">Masuk untuk mengelola pemanggilan antrian pasien.</p>

            <?php if($errors->any()): ?>
                <div class="alert alert-error">
                    <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <form action="<?php echo e(route('admin.login.submit')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        value="<?php echo e(old('email')); ?>"
                        placeholder="admin@queueflow.test"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Masuk</button>
            </form>

            <div class="text-center mt-12">
                <a href="<?php echo e(route('home')); ?>" class="back-link">Kembali ke Halaman Utama</a>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\LaravelProject\queueflow\resources\views/admin/login.blade.php ENDPATH**/ ?>