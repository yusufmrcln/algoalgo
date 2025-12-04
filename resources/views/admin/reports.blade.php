@extends('admin.layout')

@section('title', 'Laporan & Analitik')

@section('content')
<h2 class="mb-4">Laporan & Analitik</h2>

<div class="row mb-4">
    <!-- Top Menus -->
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-star"></i> Menu Terpopuler (Top 10)</h5>
            </div>
            <div class="card-body">
                @if($topMenus->count() > 0)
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
                                @foreach($topMenus as $key => $menu)
                                    <tr>
                                        <td><strong>{{ $key + 1 }}</strong></td>
                                        <td>{{ $menu->name }}</td>
                                        <td>
                                            <span class="badge bg-success">{{ $menu->orders_count ?? 0 }} pcs</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center py-4">Belum ada data penjualan</p>
                @endif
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
                @if($categoryDistribution->count() > 0)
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
                                @php
                                    $totalMenusAll = $categoryDistribution->sum('menus_count');
                                @endphp
                                @foreach($categoryDistribution as $category)
                                    @php
                                        $percentage = $totalMenusAll > 0 ? ($category->menus_count / $totalMenusAll * 100) : 0;
                                    @endphp
                                    <tr>
                                        <td>{{ $category->name }}</td>
                                        <td><strong>{{ $category->menus_count }}</strong></td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-success" role="progressbar" 
                                                     style="width: {{ $percentage }}%">
                                                    {{ number_format($percentage, 1) }}%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center py-4">Belum ada kategori</p>
                @endif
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
                        <span class="badge bg-primary rounded-pill">{{ $totalUsers }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Total Menu Items</span>
                        <span class="badge bg-primary rounded-pill">{{ $totalMenus }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Menu Aktif</span>
                        <span class="badge bg-success rounded-pill">{{ $activeMenus }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Menu Nonaktif</span>
                        <span class="badge bg-danger rounded-pill">{{ $inactiveMenus }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>User Aktif</span>
                        <span class="badge bg-success rounded-pill">{{ $activeUsers }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>User Tidak Aktif</span>
                        <span class="badge bg-danger rounded-pill">{{ $inactiveUsers }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Pesanan Hari Ini</span>
                        <span class="badge bg-primary rounded-pill">{{ $todaysOrdersCount ?? 0 }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Pendapatan Hari Ini</span>
                        <span class="badge bg-success rounded-pill">Rp {{ number_format($todaysRevenue ?? 0, 0, ',', '.') }}</span>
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
                @if($menuAnalysis->count() > 0)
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
                                @foreach($menuAnalysis as $menu)
                                    @php
                                        $finalPrice = $menu->price - ($menu->price * ($menu->discount / 100));
                                    @endphp
                                    <tr>
                                        <td><strong>{{ $menu->name }}</strong></td>
                                        <td>{{ $menu->category?->name ?? '-' }}</td>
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
                                            <span class="badge {{ $menu->is_active ? 'bg-success' : 'bg-danger' }}">
                                                {{ $menu->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center py-4">Belum ada data menu</p>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    (function(){
        const salesData = @json($salesByDay ?? []);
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
            exportBtn.href = "{{ route('admin.reports.export-sales') }}";
            exportBtn.className = 'btn btn-outline-primary mt-3';
            exportBtn.textContent = 'Export CSV (14 hari)';
            const target = document.querySelector('.card') || document.body;
            target.insertAdjacentElement('afterend', exportBtn);
        }
    })();
</script>
@endsection
