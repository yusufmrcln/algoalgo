

<?php $__env->startSection('title', 'Admin Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Dashboard Admin</h1>
        <span class="text-muted">Selamat datang, <?php echo e(Auth::user()->name); ?></span>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted">Total Users</h6>
                            <h3 class="mb-0"><?php echo e($totalUsers); ?></h3>
                        </div>
                        <i class="fas fa-users fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted">Total Menu</h6>
                            <h3 class="mb-0"><?php echo e($totalMenus); ?></h3>
                        </div>
                        <i class="fas fa-utensils fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted">Kasir Aktif</h6>
                            <h3 class="mb-0"><?php echo e($activeKasir); ?></h3>
                        </div>
                        <i class="fas fa-user-tie fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted">Kategori</h6>
                            <h3 class="mb-0"><?php echo e($totalCategories); ?></h3>
                        </div>
                        <i class="fas fa-th fa-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Features -->
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body text-center">
                    <i class="fas fa-users fa-3x text-primary mb-3"></i>
                    <h5>Manajemen User</h5>
                    <p class="text-muted small">Buat, edit, hapus user kasir dan admin</p>
                    <a href="<?php echo e(route('admin.users.index')); ?>" class="btn btn-primary btn-sm">Kelola User</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body text-center">
                    <i class="fas fa-utensils fa-3x text-success mb-3"></i>
                    <h5>Manajemen Menu</h5>
                    <p class="text-muted small">Ubah menu, harga, gambar, diskon, deskripsi</p>
                    <a href="<?php echo e(route('admin.menus.index')); ?>" class="btn btn-success btn-sm">Kelola Menu</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body text-center">
                    <i class="fas fa-chart-bar fa-3x text-info mb-3"></i>
                    <h5>Laporan & Analytics</h5>
                    <p class="text-muted small">Lihat menu populer, aktivitas user, laporan penjualan</p>
                    <a href="<?php echo e(route('admin.reports')); ?>" class="btn btn-info btn-sm">Lihat Laporan</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

style="<?php echo \Illuminate\Support\Arr::toCssStyles([]) ?>"
<style>
    .card {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.1) !important;
    }
</style>
@endstyle

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\web_algo\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>