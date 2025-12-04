<?php $__env->startSection('title', 'Laporan Pemasukan - Kasir'); ?>
<?php $__env->startSection('page_title', '💰 Laporan Pemasukan'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    
    <div class="row mb-3">
        <div class="col-md-12">
            <div class="btn-group" role="group">
                <a href="<?php echo e(route('kasir.revenue', ['view' => 'daily'])); ?>" class="btn btn-<?php echo e($view === 'daily' ? 'primary' : 'outline-primary'); ?>">Harian (Bulan Ini)</a>
                <a href="<?php echo e(route('kasir.revenue', ['view' => 'monthly'])); ?>" class="btn btn-<?php echo e($view === 'monthly' ? 'primary' : 'outline-primary'); ?>">Bulanan (Tahun Ini)</a>
            </div>
        </div>
    </div>

    
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Pemasukan</h5>
                    <p class="card-text h3">Rp <?php echo e(number_format($stats['total_revenue'] ?? 0, 0, ',', '.')); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Pesanan Selesai</h5>
                    <p class="card-text h3"><?php echo e($stats['total_orders'] ?? 0); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Rata-rata per Pesanan</h5>
                    <p class="card-text h3">Rp <?php echo e(number_format($stats['avg_order'] ?? 0, 0, ',', '.')); ?></p>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Rincian Pemasukan <?php echo e($view === 'daily' ? 'Harian' : 'Bulanan'); ?></h5>
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th><?php echo e($view === 'daily' ? 'Tanggal' : 'Bulan'); ?></th>
                                <th class="text-right">Total Pesanan</th>
                                <th class="text-right">Total Item Terjual</th>
                                <th class="text-right">Total Pemasukan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $revenues; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td>
                                        <?php if($view === 'daily'): ?>
                                            <?php echo e(\Carbon\Carbon::parse($row['date'])->format('d M Y')); ?>

                                        <?php else: ?>
                                            <?php echo e(\Carbon\Carbon::parse($row['date'])->format('F Y')); ?>

                                        <?php endif; ?>
                                    </td>
                                    <td class="text-right"><?php echo e($row['total_orders']); ?></td>
                                    <td class="text-right"><?php echo e($row['total_items']); ?></td>
                                    <td class="text-right">Rp <?php echo e(number_format($row['total_revenue'], 0, ',', '.')); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="text-center">Tidak ada data pemasukan untuk periode ini.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Menu Terlaris</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <?php $__empty_1 = true; $__currentLoopData = $topMenus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <?php echo e($menu['name']); ?>

                                <span class="badge badge-primary badge-pill"><?php echo e($menu['total_quantity']); ?> terjual</span>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <li class="list-group-item text-center">Belum ada menu yang terjual.</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Metode Pembayaran</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <?php $__empty_1 = true; $__currentLoopData = $paymentMethods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $map = [
                                    'cash' => ['icon' => '💵', 'label' => 'Tunai'],
                                    'ovo' => ['icon' => '💳', 'label' => 'OVO'],
                                    'gopay' => ['icon' => '💰', 'label' => 'GoPay'],
                                    'dana' => ['icon' => '💵', 'label' => 'DANA'],
                                    'shopeepay' => ['icon' => '🛍️', 'label' => 'ShopeePay'],
                                    'linkaja' => ['icon' => '🔗', 'label' => 'LinkAja'],
                                ];
                                $pm = $map[$method['payment_method']] ?? ['icon' => '💳', 'label' => strtoupper($method['payment_method'])];
                            ?>
                            <?php if(!empty($method['payment_method'])): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><?php echo e($pm['icon']); ?> <?php echo e($pm['label']); ?></strong>
                                </div>
                                <div>
                                    <span class="badge badge-info mr-2"><?php echo e($method['total_orders']); ?> pesanan</span>
                                    <span class="badge badge-success">Rp <?php echo e(number_format($method['total_revenue'], 0, ',', '.')); ?></span>
                                </div>
                            </li>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <li class="list-group-item text-center">Belum ada transaksi dengan metode pembayaran tercatat.</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('kasir.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\web_algo\resources\views/kasir/dashboard/revenue.blade.php ENDPATH**/ ?>