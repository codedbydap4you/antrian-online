<?php $__env->startSection('title', 'Dashboard Admin - QueueFlow'); ?>

<?php $__env->startSection('nav-actions'); ?>
    <span class="nav-user"><?php echo e(auth()->user()->name); ?></span>
    <a href="<?php echo e(route('home')); ?>" class="nav-link">Lihat Halaman Publik</a>
    <form action="<?php echo e(route('admin.logout')); ?>" method="POST" style="display: inline;">
        <?php echo csrf_field(); ?>
        <button type="submit" class="btn btn-outline btn-sm">Logout</button>
    </form>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-header">
        <h1 class="page-title">Dashboard Admin</h1>
        <p class="page-desc">Kelola pemanggilan nomor antrian pasien rumah sakit.</p>
    </div>

    <?php if(session('status')): ?>
        <div class="alert alert-info">
            <?php echo e(session('status')); ?>

        </div>
    <?php endif; ?>

    <div class="current-queue-card">
        <div class="current-label">Nomor Antrian Sedang Dipanggil</div>
        <div class="current-number">
            <?php echo e($currentQueue ? $currentQueue->queue_number : '-'); ?>

        </div>
        <div class="current-patient">
            <?php echo e($currentQueue ? $currentQueue->patient_name : 'Tidak ada antrian yang sedang dipanggil'); ?>

        </div>

        <div class="controls-row">
            <form action="<?php echo e(route('admin.queues.previous')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-navy" <?php echo e(! $hasPrevious ? 'disabled' : ''); ?>>
                    PREVIOUS
                </button>
            </form>

            <form action="<?php echo e(route('admin.queues.next')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-primary" <?php echo e(! $hasNext ? 'disabled' : ''); ?>>
                    NEXT
                </button>
            </form>
        </div>
    </div>

    <div class="card">
        <h2 class="card-title">Daftar Seluruh Antrian</h2>

        <div class="table-wrapper">
            <table class="queue-table">
                <thead>
                    <tr>
                        <th>Nomor Antrian</th>
                        <th>Nama Pasien</th>
                        <th>Status</th>
                        <th>Admin</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $queues; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $queue): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="<?php echo e($queue->status === 'called' ? 'row-called' : ''); ?>">
                            <td><?php echo e($queue->queue_number); ?></td>
                            <td><?php echo e($queue->patient_name); ?></td>
                            <td>
                                <?php if($queue->status === 'called'): ?>
                                    <span class="badge badge-called">called</span>
                                <?php elseif($queue->status === 'waiting'): ?>
                                    <span class="badge badge-waiting">waiting</span>
                                <?php else: ?>
                                    <span class="badge badge-passed">passed</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo e($queue->admin?->name ?? '-'); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" class="text-center">Belum ada data antrian.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\LaravelProject\queueflow\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>