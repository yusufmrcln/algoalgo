<?php $__env->startSection('title', 'Pesanan - Kasir'); ?>
<?php $__env->startSection('page_title', '📋 Kelola Pesanan'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Filter & Stats -->
    <div class="row mb-4">
        <div class="col-12">
            <div style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap; margin-bottom: 1rem;">
                <h6 style="margin: 0; color: #666;">Filter Status:</h6>
                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                    <a href="<?php echo e(route('kasir.orders')); ?>" class="btn-secondary <?php if(!request('status')): ?> active <?php endif; ?>" style="border: 2px solid var(--primary); color: var(--primary);">
                        <i class="fas fa-inbox"></i> Semua (<?php echo e($stats['pending'] + $stats['accepted'] + $stats['preparing']); ?>)
                    </a>
                    <a href="<?php echo e(route('kasir.orders', ['status' => 'pending'])); ?>" class="btn-secondary <?php if(request('status') === 'pending'): ?> active <?php endif; ?>">
                        <i class="fas fa-clock"></i> Pending (<?php echo e($stats['pending']); ?>)
                    </a>
                    <a href="<?php echo e(route('kasir.orders', ['status' => 'accepted'])); ?>" class="btn-secondary <?php if(request('status') === 'accepted'): ?> active <?php endif; ?>">
                        <i class="fas fa-check"></i> Diterima (<?php echo e($stats['accepted']); ?>)
                    </a>
                    <a href="<?php echo e(route('kasir.orders', ['status' => 'preparing'])); ?>" class="btn-secondary <?php if(request('status') === 'preparing'): ?> active <?php endif; ?>">
                        <i class="fas fa-fire"></i> Diproses (<?php echo e($stats['preparing']); ?>)
                    </a>
                </div>
            </div>
            <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; border-left: 4px solid var(--primary);">
                <p style="margin: 0; font-size: 0.875rem; color: #666;">
                    <strong>Alur Pesanan:</strong> Pending → Diterima → Diproses → Siap → Selesai (atau Ditolak jika ada masalah)
                </p>
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="row">
        <div class="col-12">
            <div class="table-wrapper">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>No Pesanan</th>
                            <th>Nama Pemesan</th>
                            <th>Meja</th>
                            <th>Total Pesanan</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><strong><?php echo e($order->order_number); ?></strong></td>
                                <td><?php echo e($order->customer_name); ?></td>
                                <td>Meja <?php echo e($order->table->table_number ?? '-'); ?></td>
                                <td>
                                    <?php echo e($order->menus->sum(fn($m) => $m->pivot->quantity)); ?> item
                                </td>
                                <td><strong>Rp<?php echo e(number_format($order->total_price, 0, ',', '.')); ?></strong></td>
                                <td>
                                    <?php if($order->status === 'pending'): ?>
                                        <span class="badge-pending">
                                            <i class="fas fa-exclamation-circle"></i> Menunggu Konfirmasi
                                        </span>
                                    <?php elseif($order->status === 'accepted'): ?>
                                        <span class="badge-accepted">
                                            <i class="fas fa-check"></i> Diterima
                                        </span>
                                    <?php elseif($order->status === 'preparing'): ?>
                                        <span class="badge-preparing">
                                            <i class="fas fa-fire"></i> Sedang Diproses
                                        </span>
                                    <?php elseif($order->status === 'ready'): ?>
                                        <span class="badge-ready">
                                            <i class="fas fa-check-circle"></i> Siap Disajikan
                                        </span>
                                    <?php elseif($order->status === 'completed'): ?>
                                        <span class="badge-completed">
                                            <i class="fas fa-flag-checkered"></i> Selesai
                                        </span>
                                    <?php elseif($order->status === 'rejected'): ?>
                                        <span class="badge-rejected">
                                            <i class="fas fa-times-circle"></i> Ditolak
                                        </span>
                                    <?php else: ?>
                                        <span class="badge-cancelled">
                                            <i class="fas fa-ban"></i> Dibatalkan
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo e($order->created_at->format('H:i')); ?></td>
                                <td>
                                    <div style="display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
                                        <?php if($order->status === 'pending'): ?>
                                            <div style="display: flex; gap: 0.3rem;">
                                                <form action="<?php echo e(route('kasir.orders.accept', $order)); ?>" method="POST" style="margin:0;">
                                                    <?php echo csrf_field(); ?>
                                                    <button type="submit" class="btn-action btn-accept" title="Terima pesanan">
                                                        <i class="fas fa-check"></i> Terima
                                                    </button>
                                                </form>
                                                <button type="button" class="btn-action btn-danger" onclick="showRejectForm(<?php echo e($order->id); ?>)" title="Tolak pesanan">
                                                    <i class="fas fa-times"></i> Tolak
                                                </button>
                                            </div>
                                        <?php elseif($order->status === 'accepted'): ?>
                                            <form action="<?php echo e(route('kasir.orders.updateStatus', $order)); ?>" method="POST" style="margin:0;">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="status" value="preparing">
                                                <div style="display: flex; gap: 0.3rem; align-items: center;">
                                                    <input type="number" name="estimated_minutes" class="form-control form-control-sm" placeholder="Min" value="15" min="1" style="width: 60px; padding: 0.25rem;">
                                                    <button type="submit" class="btn-action btn-preparing" title="Mulai proses dengan estimasi waktu">
                                                        <i class="fas fa-fire"></i> Proses
                                                    </button>
                                                </div>
                                            </form>
                                        <?php elseif($order->status === 'preparing'): ?>
                                            <form action="<?php echo e(route('kasir.orders.updateStatus', $order)); ?>" method="POST" style="margin:0;">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="status" value="ready">
                                                <button type="submit" class="btn-action btn-ready" title="Tandai siap disajikan">
                                                    <i class="fas fa-check-circle"></i> Siap
                                                </button>
                                            </form>
                                        <?php elseif($order->status === 'ready'): ?>
                                            <form action="<?php echo e(route('kasir.orders.updateStatus', $order)); ?>" method="POST" style="margin:0;">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="status" value="completed">
                                                <button type="submit" class="btn-action btn-completed" title="Tandai selesai">
                                                    <i class="fas fa-flag-checkered"></i> Selesai
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                        <a href="<?php echo e(route('kasir.orders.show', $order)); ?>" class="btn-action btn-detail" title="Lihat detail pesanan">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="8" style="text-align: center; padding: 2rem; color: #999;">
                                    <i class="fas fa-inbox"></i> Tidak ada pesanan
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if($orders->hasPages()): ?>
            <div class="pagination-wrapper" style="margin-top: 1.5rem;">
                <div class="pagination-container" style="display: flex; justify-content: center; align-items: center; gap: 0.5rem;">
                    
                    <?php if($orders->onFirstPage()): ?>
                        <span class="pagination-btn disabled" style="padding: 0.5rem 1rem; background: #e9ecef; color: #6c757d; border-radius: 4px; cursor: not-allowed;">
                            ← Prev
                        </span>
                    <?php else: ?>
                        <a href="<?php echo e($orders->appends(request()->query())->previousPageUrl()); ?>" class="pagination-btn" style="padding: 0.5rem 1rem; background: var(--primary); color: white; border-radius: 4px; text-decoration: none;">
                            ← Prev
                        </a>
                    <?php endif; ?>

                    
                    <div class="pagination-numbers" style="display: flex; gap: 0.25rem;">
                        <?php for($i = 1; $i <= $orders->lastPage(); $i++): ?>
                            <?php if($i == $orders->currentPage()): ?>
                                <span class="pagination-number active" style="padding: 0.5rem 0.75rem; background: var(--primary); color: white; border-radius: 4px; font-weight: bold; min-width: 40px; text-align: center;">
                                    <?php echo e($i); ?>

                                </span>
                            <?php else: ?>
                                <a href="<?php echo e($orders->appends(request()->query())->url($i)); ?>" class="pagination-number" style="padding: 0.5rem 0.75rem; background: #f8f9fa; color: #333; border-radius: 4px; text-decoration: none; min-width: 40px; text-align: center;">
                                    <?php echo e($i); ?>

                                </a>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </div>

                    
                    <?php if($orders->hasMorePages()): ?>
                        <a href="<?php echo e($orders->appends(request()->query())->nextPageUrl()); ?>" class="pagination-btn" style="padding: 0.5rem 1rem; background: var(--primary); color: white; border-radius: 4px; text-decoration: none;">
                            Next →
                        </a>
                    <?php else: ?>
                        <span class="pagination-btn disabled" style="padding: 0.5rem 1rem; background: #e9ecef; color: #6c757d; border-radius: 4px; cursor: not-allowed;">
                            Next →
                        </span>
                    <?php endif; ?>
                </div>
                
                <div class="pagination-info" style="text-align: center; margin-top: 0.75rem; color: #666; font-size: 0.875rem;">
                    Halaman <?php echo e($orders->currentPage()); ?> dari <?php echo e($orders->lastPage()); ?> (Total: <?php echo e($orders->total()); ?> pesanan)
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    // Auto-refresh setiap 10 detik
    setTimeout(() => {
        location.reload();
    }, 10000);

    // Reject form modal handler
    function showRejectForm(orderId) {
        const reason = prompt('Masukkan alasan penolakan pesanan:');
        if (reason && reason.trim()) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/kasir/orders/${orderId}/reject`;
            form.innerHTML = `
                <?php echo csrf_field(); ?>
                <input type="hidden" name="notes" value="${reason.replace(/"/g, '&quot;')}">
            `;
            document.body.appendChild(form);
            form.submit();
        }
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('kasir.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\web_algo\resources\views/kasir/dashboard/orders.blade.php ENDPATH**/ ?>