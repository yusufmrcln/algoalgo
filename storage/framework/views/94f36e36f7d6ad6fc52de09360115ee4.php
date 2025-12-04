

<?php $__env->startSection('title', 'Daftar Karyawan'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Daftar Karyawan</h2>
    <a href="<?php echo e(route('admin.employees.create')); ?>" class="btn btn-primary">Tambah Karyawan</a>
</div>

<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="search" name="q" class="form-control" placeholder="Cari nama atau posisi..." value="<?php echo e(request('q')); ?>">
        <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i> Cari</button>
        <?php if(request('q')): ?>
            <a href="<?php echo e(route('admin.employees.index')); ?>" class="btn btn-outline-secondary">Reset</a>
        <?php endif; ?>
    </div>
</form>

<div class="card">
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Posisi</th>
                    <th>Telepon</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($employee->id); ?></td>
                    <td><?php echo e($employee->name); ?></td>
                    <td><?php echo e($employee->position); ?></td>
                    <td><?php echo e($employee->phone); ?></td>
                    <td><?php echo e(ucfirst($employee->status)); ?></td>
                    <td>
                        <a href="<?php echo e(route('admin.employees.edit', $employee)); ?>" class="btn btn-sm btn-warning">Edit</a>
                        <form action="<?php echo e(route('admin.employees.destroy', $employee)); ?>" method="POST" style="display:inline-block;">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus karyawan ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>

        <?php echo e($employees->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\web_algo\resources\views/admin/employees/index.blade.php ENDPATH**/ ?>