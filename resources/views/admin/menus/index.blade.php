@extends('admin.layout')

@section('title', 'Manajemen Menu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manajemen Menu</h2>
    <a href="{{ route('admin.menus.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Menu
    </a>
</div>

<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="search" name="q" class="form-control" placeholder="Cari nama menu atau kategori..." value="{{ request('q') }}">
        <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i> Cari</button>
        @if(request('q'))
            <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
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
        <form id="bulk-form" method="POST" action="{{ route('admin.menus.bulk') }}">
            @csrf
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
                @forelse($menus as $menu)
                    @php
                        $finalPrice = $menu->price - ($menu->price * ($menu->discount / 100));
                    @endphp
                    <tr data-id="{{ $menu->id }}">
                        <td><input type="checkbox" class="row-checkbox" value="{{ $menu->id }}"></td>
                        <td>
                            @if($menu->image_path)
                                <img src="{{ asset('storage/' . $menu->image_path) }}" 
                                     alt="{{ $menu->name }}" style="height: 40px; width: 40px; object-fit: cover; border-radius: 6px;">
                            @else
                                <div style="height: 40px; width: 40px; background: #e2e8f0; border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-image text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td><strong>{{ $menu->name }}</strong></td>
                        <td>{{ $menu->category->name }}</td>
                        <td>Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                        <td>
                            @if($menu->discount > 0)
                                <span class="badge bg-warning">{{ $menu->discount }}%</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td><strong class="text-success">Rp {{ number_format($finalPrice, 0, ',', '.') }}</strong></td>
                        <td>
                            <span class="badge status-badge {{ $menu->is_active ? 'bg-success' : 'bg-danger' }}" data-id="{{ $menu->id }}">
                                {{ $menu->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-sm btn-warning" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST" style="display:inline;" class="ajax-delete">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Tidak ada menu</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    </div>
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-4">
    {{ $menus->links('pagination::bootstrap-5') }}
</div>
@section('scripts')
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
@endsection
@endsection
