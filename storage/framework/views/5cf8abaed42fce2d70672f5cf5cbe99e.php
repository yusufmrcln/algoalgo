

<?php $__env->startSection('title', 'Laporan & Analitik'); ?>

<?php $__env->startSection('content'); ?>
<h2 class="mb-4">Laporan & Analitik</h2>

<div class="row mb-4">
    <!-- Top Menus -->
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-star"></i> Menu Terpopuler (Top 10)</h5>
            </div>
            <div class="card-body">
                <?php if($topMenus->count() > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Menu</th>
                                    <th>Terjual</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $topMenus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><strong><?php echo e($key + 1); ?></strong></td>
                                        <td><?php echo e($menu->name); ?></td>
                                        <td>
                                            <span class="badge bg-success"><?php echo e($menu->orders_count ?? 0); ?> pcs</span>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center py-4">Belum ada data penjualan</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <!-- Category Distribution -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-list"></i> Distribusi Kategori</h5>
            </div>
            <div class="card-body">
                <?php if($categoryDistribution->count() > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Kategori</th>
                                    <th>Jumlah Menu</th>
                                    <th>Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $totalMenusAll = $categoryDistribution->sum('menus_count');
                                ?>
                                <?php $__currentLoopData = $categoryDistribution; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $percentage = $totalMenusAll > 0 ? ($category->menus_count / $totalMenusAll * 100) : 0;
                                    ?>
                                    <tr>
                                        <td><?php echo e($category->name); ?></td>
                                        <td><strong><?php echo e($category->menus_count); ?></strong></td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-success" role="progressbar" 
                                                     style="width: <?php echo e($percentage); ?>%">
                                                    <?php echo e(number_format($percentage, 1)); ?>%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center py-4">Belum ada kategori</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- System Status -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="fas fa-heartbeat"></i> Status Sistem</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Total Users</span>
                        <span class="badge bg-primary rounded-pill"><?php echo e($totalUsers); ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Total Menu Items</span>
                        <span class="badge bg-primary rounded-pill"><?php echo e($totalMenus); ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Menu Aktif</span>
                        <span class="badge bg-success rounded-pill"><?php echo e($activeMenus); ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Menu Nonaktif</span>
                        <span class="badge bg-danger rounded-pill"><?php echo e($inactiveMenus); ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>User Aktif</span>
                        <span class="badge bg-success rounded-pill"><?php echo e($activeUsers); ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>User Tidak Aktif</span>
                        <span class="badge bg-danger rounded-pill"><?php echo e($inactiveUsers); ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Pesanan Hari Ini</span>
                        <span class="badge bg-primary rounded-pill"><?php echo e($todaysOrdersCount ?? 0); ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Pendapatan Hari Ini</span>
                        <span class="badge bg-success rounded-pill">Rp <?php echo e(number_format($todaysRevenue ?? 0, 0, ',', '.')); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Menu Profitability (dengan diskon) -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Analisis Menu (Harga & Diskon)</h5>
            </div>
            <div class="card-body">
                <?php if($menuAnalysis->count() > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Menu</th>
                                    <th>Kategori</th>
                                    <th>Harga Normal</th>
                                    <th>Diskon</th>
                                    <th>Harga Jual</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $menuAnalysis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $finalPrice = $menu->price - ($menu->price * ($menu->discount / 100));
                                    ?>
                                    <tr>
                                        <td><strong><?php echo e($menu->name); ?></strong></td>
                                        <td><?php echo e($menu->category?->name ?? '-'); ?></td>
                                        <td>Rp <?php echo e(number_format($menu->price, 0, ',', '.')); ?></td>
                                        <td>
                                            <?php if($menu->discount > 0): ?>
                                                <span class="badge bg-warning"><?php echo e($menu->discount); ?>%</span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><strong class="text-success">Rp <?php echo e(number_format($finalPrice, 0, ',', '.')); ?></strong></td>
                                        <td>
                                            <span class="badge <?php echo e($menu->is_active ? 'bg-success' : 'bg-danger'); ?>">
                                                <?php echo e($menu->is_active ? 'Aktif' : 'Nonaktif'); ?>

                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center py-4">Belum ada data menu</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    (function(){
        const salesData = <?php echo json_encode($salesByDay ?? [], 15, 512) ?>;
        if (salesData.length > 0) {
            const labels = salesData.map(s => s.label);
            const totals = salesData.map(s => s.total);

            const canvas = document.createElement('canvas');
            canvas.id = 'salesChart';
            document.querySelector('.container-fluid')?.appendChild(canvas);

            const ctx = canvas.getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Pendapatan (per hari)',
                        data: totals,
                        borderColor: '#4e73df',
                        backgroundColor: 'rgba(78,115,223,0.05)',
                        fill: true,
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            // Add export CSV button
            const exportBtn = document.createElement('a');
            exportBtn.href = "<?php echo e(route('admin.reports.export-sales')); ?>";
            exportBtn.className = 'btn btn-outline-primary mt-3';
            exportBtn.textContent = 'Export CSV (14 hari)';
            const target = document.querySelector('.card') || document.body;
            target.insertAdjacentElement('afterend', exportBtn);
        }
    })();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\web_algo\resources\views/admin/reports.blade.php ENDPATH**/ ?>