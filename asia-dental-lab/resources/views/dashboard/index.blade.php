@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Asia Dental Lab / Dashboard')

@push('styles')
<style>
.stat-card-blue   { background: linear-gradient(135deg, #1565C0, #1976D2); color: white; border: none; }
.stat-card-blue .stat-info .label, .stat-card-blue .stat-info .trend { color: rgba(255,255,255,0.8); }
.stat-card-blue .stat-info .value { color: white; }
.stat-card-blue .stat-icon { background: rgba(255,255,255,0.2); color: white; }
.chart-container { position: relative; height: 240px; }
.activity-item { display: flex; gap: 10px; padding: 8px 0; border-bottom: 1px solid var(--border-color); }
.activity-item:last-child { border-bottom: none; }
.activity-icon { width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 13px; flex-shrink: 0; }
.activity-content .title { font-size: 13px; font-weight: 500; color: var(--text-primary); }
.activity-content .time { font-size: 11px; color: var(--text-secondary); }
.overdue-item { display: flex; align-items: center; gap: 10px; padding: 8px 0; border-bottom: 1px solid var(--border-color); }
.overdue-item:last-child { border-bottom: none; }
</style>
@endpush

@section('content')
<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-lg-3">
        <a href="{{ route('orders.index') }}" class="stat-card d-block">
            <div class="stat-icon" style="background:#dbeafe;color:#1d4ed8">
                <i class="fa-solid fa-clipboard-list"></i>
            </div>
            <div class="stat-info">
                <div class="label">Total Order</div>
                <div class="value" id="stat-total">{{ $stats['total_orders'] }}</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-lg-3">
        <a href="{{ route('orders.index', ['status'=>'menunggu']) }}" class="stat-card d-block">
            <div class="stat-icon" style="background:#e2e8f0;color:#64748b">
                <i class="fa-solid fa-clock"></i>
            </div>
            <div class="stat-info">
                <div class="label">Menunggu</div>
                <div class="value" id="stat-menunggu">{{ $stats['menunggu'] }}</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-lg-3">
        <a href="{{ route('orders.index', ['status'=>'diproses']) }}" class="stat-card d-block">
            <div class="stat-icon" style="background:#dbeafe;color:#1d4ed8">
                <i class="fa-solid fa-gears"></i>
            </div>
            <div class="stat-info">
                <div class="label">Sedang Diproses</div>
                <div class="value" id="stat-diproses">{{ $stats['diproses'] }}</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-lg-3">
        <a href="{{ route('orders.index', ['status'=>'siap_dikirim']) }}" class="stat-card d-block">
            <div class="stat-icon" style="background:#fef3c7;color:#d97706">
                <i class="fa-solid fa-box-open"></i>
            </div>
            <div class="stat-info">
                <div class="label">Siap Dikirim</div>
                <div class="value" id="stat-siap">{{ $stats['siap_dikirim'] }}</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-lg-3">
        <a href="{{ route('orders.index', ['status'=>'sudah_dikirim']) }}" class="stat-card d-block">
            <div class="stat-icon" style="background:#ede9fe;color:#7c3aed">
                <i class="fa-solid fa-truck"></i>
            </div>
            <div class="stat-info">
                <div class="label">Sudah Dikirim</div>
                <div class="value" id="stat-dikirim">{{ $stats['sudah_dikirim'] }}</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-lg-3">
        <a href="{{ route('orders.index', ['status'=>'sudah_diterima']) }}" class="stat-card d-block">
            <div class="stat-icon" style="background:#d1fae5;color:#059669">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div class="stat-info">
                <div class="label">Sudah Diterima</div>
                <div class="value" id="stat-diterima">{{ $stats['sudah_diterima'] }}</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-lg-3">
        <div class="stat-card" style="border-color:#fca5a5">
            <div class="stat-icon" style="background:#fee2e2;color:#dc2626">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div class="stat-info">
                <div class="label">Terlambat</div>
                <div class="value" style="color:#dc2626" id="stat-overdue">{{ $stats['overdue'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-3">
        <div class="stat-card" style="border-color:#fde68a">
            <div class="stat-icon" style="background:#fef3c7;color:#d97706">
                <i class="fa-solid fa-fire"></i>
            </div>
            <div class="stat-info">
                <div class="label">URGENT</div>
                <div class="value" style="color:#d97706" id="stat-urgent">{{ $stats['urgent'] }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header">
                <i class="fa-solid fa-chart-line text-primary"></i>
                <h6 class="card-header-title">Order Per Hari (14 Hari Terakhir)</h6>
            </div>
            <div class="card-body p-3">
                <div class="chart-container">
                    <canvas id="dailyChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="fa-solid fa-chart-pie text-primary"></i>
                <h6 class="card-header-title">Jenis Model Gigi</h6>
            </div>
            <div class="card-body p-3">
                <div class="chart-container">
                    <canvas id="typeChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header">
                <i class="fa-solid fa-chart-bar text-primary"></i>
                <h6 class="card-header-title">Order Per Bulan (6 Bulan Terakhir)</h6>
            </div>
            <div class="card-body p-3">
                <div class="chart-container">
                    <canvas id="monthlyChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation text-danger"></i>
                    <h6 class="card-header-title">Order Terlambat</h6>
                </div>
                <span class="badge bg-danger">{{ $stats['overdue'] }}</span>
            </div>
            <div class="card-body p-3">
                @forelse($overdueOrders as $order)
                <div class="overdue-item">
                    <div class="flex-grow-1">
                        <div style="font-size:13px;font-weight:600;color:var(--text-primary)">
                            {{ $order->order_number }}
                        </div>
                        <div style="font-size:12px;color:var(--text-secondary)">
                            {{ $order->patient_name }} &bull; {{ $order->clinic->name }}
                        </div>
                        <div style="font-size:11px;color:#dc2626;margin-top:2px">
                            <i class="fa-solid fa-calendar-xmark me-1"></i>
                            Deadline: {{ $order->deadline->format('d M Y') }}
                            ({{ $order->deadline->diffForHumans() }})
                        </div>
                    </div>
                    <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary py-1 px-2" style="font-size:11px">
                        Detail
                    </a>
                </div>
                @empty
                <div class="text-center py-4" style="color:var(--text-secondary);font-size:13px">
                    <i class="fa-solid fa-circle-check fa-2x mb-2 text-success"></i><br>
                    Tidak ada order terlambat
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders & Activity -->
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-list text-primary"></i>
                    <h6 class="card-header-title">Order Terbaru</h6>
                </div>
                <a href="{{ route('orders.index') }}" class="btn btn-sm btn-outline-primary" style="font-size:12px">
                    Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No. Order</th>
                                <th>Pasien</th>
                                <th>Jenis</th>
                                <th>Deadline</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                            <tr>
                                <td>
                                    <a href="{{ route('orders.show', $order) }}" class="text-primary fw-semibold" style="font-size:12px">
                                        {{ $order->order_number }}
                                    </a>
                                    @if($order->priority === 'urgent')
                                        <span class="badge badge-urgent ms-1" style="font-size:9px">URGENT</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="font-size:13px;font-weight:500">{{ $order->patient_name }}</div>
                                    <div style="font-size:11px;color:var(--text-secondary)">{{ $order->doctor->name }}</div>
                                </td>
                                <td><span style="font-size:12px">{{ $order->product_type_label }}</span></td>
                                <td>
                                    <span style="font-size:12px;color:{{ $order->is_overdue ? '#dc2626' : 'var(--text-secondary)' }}">
                                        {{ $order->deadline->format('d M Y') }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $order->status }}" style="font-size:11px">
                                        {{ $order->status_label }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center py-4" style="color:var(--text-secondary)">Belum ada order</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-header">
                <i class="fa-solid fa-truck text-warning"></i>
                <h6 class="card-header-title">Belum Diverifikasi</h6>
                <span class="badge bg-warning text-dark ms-auto">{{ $unverifiedShipments->count() }}</span>
            </div>
            <div class="card-body p-3">
                @forelse($unverifiedShipments as $shipment)
                <div class="d-flex align-items-center gap-2 py-2 border-bottom">
                    <div class="flex-grow-1">
                        <div style="font-size:13px;font-weight:500">{{ $shipment->order->order_number }}</div>
                        <div style="font-size:11px;color:var(--text-secondary)">
                            {{ $shipment->courier }} &bull; {{ $shipment->shipped_date->format('d M') }}
                        </div>
                    </div>
                    <a href="{{ route('verifications.form', $shipment->order) }}" class="btn btn-sm btn-warning py-1 px-2" style="font-size:11px">
                        Verifikasi
                    </a>
                </div>
                @empty
                <div class="text-center py-3" style="color:var(--text-secondary);font-size:13px">
                    <i class="fa-solid fa-circle-check text-success"></i> Semua terverifikasi
                </div>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <i class="fa-solid fa-history text-primary"></i>
                <h6 class="card-header-title">Aktivitas Terbaru</h6>
            </div>
            <div class="card-body p-3">
                @foreach($activityLogs->take(6) as $log)
                <div class="activity-item">
                    <div class="activity-icon" style="background:#dbeafe;color:#1d4ed8">
                        <i class="fa-solid fa-bolt"></i>
                    </div>
                    <div class="activity-content flex-grow-1">
                        <div class="title">{{ Str::limit($log->description, 50) }}</div>
                        <div class="time">
                            {{ $log->user?->name ?? 'System' }} &bull; {{ $log->created_at->diffForHumans() }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const dailyLabels = @json(array_column($dailyData, 'date'));
const dailyCounts = @json(array_column($dailyData, 'count'));
const monthlyLabels = @json(array_column($monthlyData, 'month'));
const monthlyCounts = @json(array_column($monthlyData, 'count'));
const typeData = @json($typeData);

const typeLabels = {
    crown: 'Crown', bridge: 'Bridge', full_denture: 'Full Denture',
    partial_denture: 'Partial Denture', veneer: 'Veneer', implant: 'Implant', other: 'Lainnya'
};

const colors = ['#1565C0','#42A5F5','#0288D1','#00BCD4','#26A69A','#43A047','#7E57C2'];
const isDark = document.documentElement.classList.contains('dark');
const gridColor = isDark ? 'rgba(255,255,255,0.1)' : 'rgba(0,0,0,0.05)';
const textColor = isDark ? '#9ca3af' : '#64748b';

Chart.defaults.font.family = 'Inter';
Chart.defaults.font.size = 11;

// Daily Chart
new Chart(document.getElementById('dailyChart'), {
    type: 'bar',
    data: {
        labels: dailyLabels,
        datasets: [{
            label: 'Jumlah Order',
            data: dailyCounts,
            backgroundColor: 'rgba(21,101,192,0.8)',
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { color: textColor, stepSize: 1 }, grid: { color: gridColor } },
            x: { ticks: { color: textColor }, grid: { display: false } }
        }
    }
});

// Monthly Chart
new Chart(document.getElementById('monthlyChart'), {
    type: 'line',
    data: {
        labels: monthlyLabels,
        datasets: [{
            label: 'Jumlah Order',
            data: monthlyCounts,
            borderColor: '#1565C0',
            backgroundColor: 'rgba(21,101,192,0.1)',
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#1565C0',
            pointRadius: 5,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { color: textColor }, grid: { color: gridColor } },
            x: { ticks: { color: textColor }, grid: { display: false } }
        }
    }
});

// Type Pie Chart
const typeKeys = Object.keys(typeData);
const typeValues = Object.values(typeData);
new Chart(document.getElementById('typeChart'), {
    type: 'doughnut',
    data: {
        labels: typeKeys.map(k => typeLabels[k] || k),
        datasets: [{
            data: typeValues,
            backgroundColor: colors,
            borderWidth: 2,
            borderColor: isDark ? '#1f2937' : '#ffffff',
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: {
            legend: { position: 'bottom', labels: { color: textColor, padding: 10, font: { size: 11 } } }
        },
        cutout: '60%'
    }
});

// Auto-refresh stats every 30 seconds
setInterval(() => {
    fetch('{{ route("dashboard.stats") }}')
        .then(r => r.json())
        .then(data => {
            document.getElementById('stat-total').textContent = data.total_orders;
            document.getElementById('stat-menunggu').textContent = data.menunggu;
            document.getElementById('stat-diproses').textContent = data.diproses;
            document.getElementById('stat-siap').textContent = data.siap_dikirim;
            document.getElementById('stat-dikirim').textContent = data.sudah_dikirim;
            document.getElementById('stat-diterima').textContent = data.sudah_diterima;
            document.getElementById('stat-overdue').textContent = data.overdue;
        });
}, 30000);
</script>
@endpush
