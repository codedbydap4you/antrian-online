<?php $__env->startSection('title', 'QueueFlow - Antrian Pasien Rumah Sakit'); ?>

<?php $__env->startSection('nav-actions'); ?>
    <?php if(auth()->guard()->check()): ?>
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link">Dashboard Admin</a>
    <?php else: ?>
        <a href="<?php echo e(route('admin.login')); ?>" class="nav-link">Login Admin</a>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-header">
        <h1 class="page-title">QueueFlow</h1>
        <p class="page-desc">Sistem informasi pemantauan antrian pasien rumah sakit secara langsung.</p>
    </div>

    <div class="current-queue-card">
        <div class="current-label">Nomor Antrian Saat Ini</div>
        <div id="current-queue-number" class="current-number">
            <?php echo e($currentQueue ? $currentQueue->queue_number : '-'); ?>

        </div>
        <div id="current-patient-name" class="current-patient">
            <?php echo e($currentQueue ? $currentQueue->patient_name : 'Belum ada antrian yang dipanggil'); ?>

        </div>
        <div id="last-updated" class="update-info">
            Diperbarui otomatis setiap 2 detik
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
                    </tr>
                </thead>
                <tbody id="queue-table-body">
                    <?php $__empty_1 = true; $__currentLoopData = $queues; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $queue): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="<?php echo e($queue->status === 'called' ? 'row-called' : ''); ?>">
                            <td><?php echo e($queue->queue_number); ?></td>
                            <td><?php echo e($queue->patient_name); ?></td>
                            <td>
                                <?php if($queue->status === 'called'): ?>
                                    <span class="badge badge-called">Dipanggil</span>
                                <?php elseif($queue->status === 'waiting'): ?>
                                    <span class="badge badge-waiting">Menunggu</span>
                                <?php else: ?>
                                    <span class="badge badge-passed">Selesai</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="3" class="text-center">Belum ada data antrian.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    const statusEndpoint = "<?php echo e(route('queues.status')); ?>";
    const currentNumberEl = document.getElementById('current-queue-number');
    const currentPatientEl = document.getElementById('current-patient-name');
    const lastUpdatedEl = document.getElementById('last-updated');
    const tableBodyEl = document.getElementById('queue-table-body');

    function getStatusBadge(status) {
        const span = document.createElement('span');
        span.classList.add('badge');

        if (status === 'called') {
            span.classList.add('badge-called');
            span.textContent = 'Dipanggil';
        } else if (status === 'waiting') {
            span.classList.add('badge-waiting');
            span.textContent = 'Menunggu';
        } else {
            span.classList.add('badge-passed');
            span.textContent = 'Selesai';
        }

        return span;
    }

    function renderQueues(data) {
        if (data.current_queue) {
            currentNumberEl.textContent = data.current_queue.queue_number;
            currentPatientEl.textContent = data.current_queue.patient_name;
        } else {
            currentNumberEl.textContent = '-';
            currentPatientEl.textContent = 'Belum ada antrian yang dipanggil';
        }

        if (data.updated_at) {
            lastUpdatedEl.textContent = 'Terakhir diperbarui: ' + data.updated_at + ' (otomatis setiap 2 detik)';
        }

        tableBodyEl.innerHTML = '';

        if (!data.queues || data.queues.length === 0) {
            const emptyRow = document.createElement('tr');
            const emptyCell = document.createElement('td');
            emptyCell.colSpan = 3;
            emptyCell.className = 'text-center';
            emptyCell.textContent = 'Belum ada data antrian.';
            emptyRow.appendChild(emptyCell);
            tableBodyEl.appendChild(emptyRow);
            return;
        }

        data.queues.forEach(function (queue) {
            const row = document.createElement('tr');
            if (queue.status === 'called') {
                row.className = 'row-called';
            }

            const numberCell = document.createElement('td');
            numberCell.textContent = queue.queue_number;

            const nameCell = document.createElement('td');
            nameCell.textContent = queue.patient_name;

            const statusCell = document.createElement('td');
            statusCell.appendChild(getStatusBadge(queue.status));

            row.appendChild(numberCell);
            row.appendChild(nameCell);
            row.appendChild(statusCell);

            tableBodyEl.appendChild(row);
        });
    }

    async function fetchQueueStatus() {
        try {
            const response = await fetch(statusEndpoint, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                return;
            }

            const data = await response.json();
            renderQueues(data);
        } catch (error) {
            // Abaikan error sementara saat polling agar tetap berjalan pada interval berikutnya.
        }
    }

    setInterval(fetchQueueStatus, 2000);
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\LaravelProject\queueflow\resources\views/queue/index.blade.php ENDPATH**/ ?>