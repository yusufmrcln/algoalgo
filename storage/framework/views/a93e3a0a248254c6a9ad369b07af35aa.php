

<?php $__env->startSection('title', 'Manajemen Menu'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manajemen Menu</h2>
    <a href="<?php echo e(route('admin.menus.create')); ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Menu
    </a>
</div>

<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="search" name="q" class="form-control" placeholder="Cari nama menu atau kategori..." value="<?php echo e(request('q')); ?>">
        <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i> Cari</button>
        <?php if(request('q')): ?>
            <a href="<?php echo e(route('admin.menus.index')); ?>" class="btn btn-outline-secondary">Reset</a>
        <?php endif; ?>
    </div>
</form>

<div class="card">
    <div class="card-body">
        <div class="d-flex gap-2 mb-3 align-items-center">
            <div>
                <select id="bulk-action" class="form-select">
                    <option value="">Bulk action</option>
                    <option value="activate">Activate</option>
                    <option value="deactivate">Deactivate</option>
                    <option value="delete">Delete</option>
                </select>
            </div>
            <div>
                <button id="apply-bulk" class="btn btn-outline-primary">Apply</button>
            </div>
        </div>
        <form id="bulk-form" method="POST" action="<?php echo e(route('admin.menus.bulk')); ?>">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" id="bulk-action-input" value="">
        </form>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width:40px"><input type="checkbox" id="select-all"></th>
                    <th>Gambar</th>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Diskon</th>
                    <th>Harga Akhir</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $finalPrice = $menu->price - ($menu->price * ($menu->discount / 100));
                    ?>
                    <tr data-id="<?php echo e($menu->id); ?>">
                        <td><input type="checkbox" class="row-checkbox" value="<?php echo e($menu->id); ?>"></td>
                        <td>
                            <?php if($menu->image_path): ?>
                                <img src="<?php echo e(asset('storage/' . $menu->image_path)); ?>" 
                                     alt="<?php echo e($menu->name); ?>" style="height: 40px; width: 40px; object-fit: cover; border-radius: 6px;">
                            <?php else: ?>
                                <div style="height: 40px; width: 40px; background: #e2e8f0; border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-image text-muted"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><strong><?php echo e($menu->name); ?></strong></td>
                        <td><?php echo e($menu->category->name); ?></td>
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
                            <span class="badge status-badge <?php echo e($menu->is_active ? 'bg-success' : 'bg-danger'); ?>" data-id="<?php echo e($menu->id); ?>">
                                <?php echo e($menu->is_active ? 'Aktif' : 'Nonaktif'); ?>

                            </span>
                        </td>
                        <td>
                            <a href="<?php echo e(route('admin.menus.edit', $menu)); ?>" class="btn btn-sm btn-warning" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="<?php echo e(route('admin.menus.destroy', $menu)); ?>" method="POST" style="display:inline;" class="ajax-delete">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Tidak ada menu</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    </div>
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-4">
    <?php echo e($menus->links('pagination::bootstrap-5')); ?>

</div>
<?php $__env->startSection('scripts'); ?>
<script>
    (function(){
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        document.querySelectorAll('.toggle-status-btn').forEach(btn => {
            btn.addEventListener('click', async function(){
                const id = this.dataset.id;
                const url = `/admin/menus/${id}/toggle-status`;
                this.disabled = true;
                try{
                    const res = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': token,
                            'Accept': 'application/json',
                        }
                    });
                    if (!res.ok) throw new Error('Network response not ok');
                    const badge = document.querySelector('.status-badge[data-id="' + id + '"]');
                    if (badge) {
                        if (badge.classList.contains('bg-success')) {
                            badge.classList.remove('bg-success');
                            badge.classList.add('bg-danger');
                            badge.textContent = 'Nonaktif';
                        } else {
                            badge.classList.remove('bg-danger');
                            badge.classList.add('bg-success');
                            badge.textContent = 'Aktif';
                        }
                    }
                    if (this.classList.contains('btn-info')) {
                        this.classList.remove('btn-info');
                        this.classList.add('btn-secondary');
                        this.title = 'Aktifkan';
                        this.querySelector('i').classList.remove('fa-eye-slash');
                        this.querySelector('i').classList.add('fa-eye');
                    } else {
                        this.classList.remove('btn-secondary');
                        this.classList.add('btn-info');
                        this.title = 'Nonaktifkan';
                        this.querySelector('i').classList.remove('fa-eye');
                        this.querySelector('i').classList.add('fa-eye-slash');
                    }
                } catch (e) {
                    alert('Gagal mengubah status menu. Refresh dan coba lagi.');
                } finally {
                    this.disabled = false;
                }
            });
        });

        // Bulk actions
        const selectAll = document.getElementById('select-all');
        const checkboxes = document.querySelectorAll('.row-checkbox');
        selectAll?.addEventListener('change', function(){
            checkboxes.forEach(cb => cb.checked = selectAll.checked);
        });

        document.getElementById('apply-bulk')?.addEventListener('click', function(e){
            e.preventDefault();
            const action = document.getElementById('bulk-action').value;
            if (!action) { alert('Pilih aksi terlebih dahulu'); return; }
            const selected = Array.from(document.querySelectorAll('.row-checkbox:checked')).map(i => i.value);
            if (selected.length === 0) { alert('Pilih minimal 1 item'); return; }
            if (action === 'delete' && !confirm('Yakin ingin menghapus item terpilih?')) return;

            const form = document.getElementById('bulk-form');
            form.querySelectorAll('input[name="ids[]"]').forEach(n => n.remove());
            selected.forEach(id => {
                const inp = document.createElement('input');
                inp.type = 'hidden';
                inp.name = 'ids[]';
                inp.value = id;
                form.appendChild(inp);
            });
            document.getElementById('bulk-action-input').value = action;
            form.submit();
        });
    })();
</script>
    <script>
        (function(){
            const tokenMeta = document.querySelector('meta[name="csrf-token"]');
            const token = tokenMeta ? tokenMeta.getAttribute('content') : '';

            document.querySelectorAll('form.ajax-delete').forEach(form => {
                form.addEventListener('submit', async function(e){
                    e.preventDefault();
                    if (!confirm('Hapus menu ini?')) return;
                    const url = form.action;
                    const tr = form.closest('tr');
                    try {
                        const resp = await fetch(url, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': token,
                                'Accept': 'application/json',
                            }
                        });
                        if (!resp.ok) {
                            const body = await resp.json().catch(()=>null);
                            throw new Error(body?.message || 'Gagal menghapus menu');
                        }
                        const data = await resp.json().catch(()=>null);
                        // Remove row from table
                        if (tr) tr.remove();
                        // Optionally show a small toast/alert
                        alert('Menu berhasil dihapus');
                    } catch (err) {
                        alert('Gagal menghapus menu: ' + err.message);
                    }
                });
            });
        })();
    </script>
<?php $__env->stopSection(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\web_algo\resources\views/admin/menus/index.blade.php ENDPATH**/ ?>