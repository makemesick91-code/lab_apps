@extends('layouts.app')
@section('title', 'Laporan')
@section('page-title', 'Laporan')
@section('breadcrumb', 'Laporan')

@section('content')
<div class="row g-3">
    <!-- Filter Panel -->
    <div class="col-lg-3">
        <div class="card sticky-top" style="top:80px">
            <div class="card-header">
                <i class="fa-solid fa-filter text-primary"></i>
                <h6 class="card-header-title">Filter Laporan</h6>
            </div>
            <div class="card-body p-3">
                <form method="GET" id="reportForm">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:12px">Jenis Laporan</label>
                        <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="orders_masuk" {{ request('type','orders_masuk')=='orders_masuk' ? 'selected':'' }}>Order Masuk</option>
                            <option value="orders_keluar" {{ request('type')=='orders_keluar' ? 'selected':'' }}>Order Keluar</option>
                            <option value="orders_selesai" {{ request('type')=='orders_selesai' ? 'selected':'' }}>Order Selesai</option>
                            <option value="pengiriman" {{ request('type')=='pengiriman' ? 'selected':'' }}>Pengiriman</option>
                            <option value="penerimaan" {{ request('type')=='penerimaan' ? 'selected':'' }}>Penerimaan/Verifikasi</option>
                            <option value="keterlambatan" {{ request('type')=='keterlambatan' ? 'selected':'' }}>Keterlambatan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:12px">Dari Tanggal</label>
                        <input type="date" name="date_from" class="form-control form-control-sm"
                            value="{{ request('date_from', now()->startOfMonth()->toDateString()) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:12px">Sampai Tanggal</label>
                        <input type="date" name="date_to" class="form-control form-control-sm"
                            value="{{ request('date_to', now()->toDateString()) }}">
                    </div>
                    @if(!auth()->user()->isKlinik())
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:12px">Klinik</label>
                        <select name="clinic_id" class="form-select form-select-sm">
                            <option value="">Semua Klinik</option>
                            @foreach($clinics as $clinic)
                                <option value="{{ $clinic->id }}" {{ request('clinic_id')==$clinic->id ? 'selected':'' }}>{{ $clinic->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:12px">Dokter</label>
                        <select name="doctor_id" class="form-select form-select-sm">
                            <option value="">Semua Dokter</option>
                            @foreach($doctors as $doctor)
                                <option value="{{ $doctor->id }}" {{ request('doctor_id')==$doctor->id ? 'selected':'' }}>{{ $doctor->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:12px">Jenis Model</label>
                        <select name="product_type" class="form-select form-select-sm">
                            <option value="">Semua Jenis</option>
                            @foreach(\App\Models\Order::$productTypeLabels as $val => $label)
                                <option value="{{ $val }}" {{ request('product_type')==$val ? 'selected':'' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100 mb-2">
                        <i class="fa-solid fa-filter me-1"></i> Terapkan Filter
                    </button>
                </form>
                <div class="d-flex gap-2">
                    <a href="{{ request()->fullUrlWithQuery(['export'=>'pdf']) }}" class="btn btn-danger btn-sm flex-fill" id="exportPdf">
                        <i class="fa-solid fa-file-pdf me-1"></i> PDF
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['export'=>'excel']) }}" class="btn btn-success btn-sm flex-fill" id="exportExcel">
                        <i class="fa-solid fa-file-excel me-1"></i> Excel
                    </a>
                </div>
                <button onclick="window.print()" class="btn btn-outline-secondary btn-sm w-100 mt-2">
                    <i class="fa-solid fa-print me-1"></i> Print
                </button>
            </div>
        </div>
    </div>

    <!-- Report Table -->
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-chart-bar text-primary"></i>
                    <h6 class="card-header-title">{{ $data['title'] ?? 'Laporan' }}</h6>
                </div>
                <span style="font-size:12px;color:var(--text-secondary)">
                    {{ request('date_from', now()->startOfMonth()->format('d M Y')) }} - {{ request('date_to', now()->format('d M Y')) }}
                </span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    @if(isset($data['orders']))
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No. Order</th>
                                <th>Tanggal</th>
                                <th>Pasien</th>
                                <th>Dokter</th>
                                <th>Klinik</th>
                                <th>Jenis Model</th>
                                <th>Deadline</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data['orders'] as $order)
                            <tr>
                                <td><a href="{{ route('orders.show', $order) }}" class="text-primary fw-semibold" style="font-size:12px;text-decoration:none">{{ $order->order_number }}</a></td>
                                <td style="font-size:12px">{{ $order->order_date->format('d M Y') }}</td>
                                <td style="font-size:12px;font-weight:500">{{ $order->patient_name }}</td>
                                <td style="font-size:12px">{{ $order->doctor->name }}</td>
                                <td style="font-size:12px">{{ $order->clinic->name }}</td>
                                <td style="font-size:12px">{{ $order->product_type_label }}</td>
                                <td style="font-size:12px;color:{{ $order->is_overdue ? '#dc2626':'' }}">{{ $order->deadline->format('d M Y') }}</td>
                                <td><span class="badge badge-{{ $order->status }}" style="font-size:10px">{{ $order->status_label }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="8" class="text-center py-4" style="color:var(--text-secondary)">Tidak ada data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    @if(method_exists($data['orders'], 'hasPages') && $data['orders']->hasPages())
                        <div class="p-3 border-top">{{ $data['orders']->links() }}</div>
                    @endif

                    @elseif(isset($data['shipments']))
                    <table class="data-table">
                        <thead>
                            <tr><th>No. Pengiriman</th><th>No. Order</th><th>Klinik</th><th>Kurir</th><th>No. Resi</th><th>Tanggal Kirim</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @forelse($data['shipments'] as $shipment)
                            <tr>
                                <td style="font-size:12px;font-weight:600">{{ $shipment->shipment_number }}</td>
                                <td><a href="{{ route('orders.show', $shipment->order) }}" class="text-primary" style="font-size:12px">{{ $shipment->order->order_number }}</a></td>
                                <td style="font-size:12px">{{ $shipment->order->clinic->name }}</td>
                                <td style="font-size:12px">{{ $shipment->courier }}</td>
                                <td style="font-size:12px">{{ $shipment->tracking_number ?? '-' }}</td>
                                <td style="font-size:12px">{{ $shipment->shipped_date->format('d M Y') }}</td>
                                <td><span class="badge bg-primary" style="font-size:10px">{{ $shipment->status_label }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="7" class="text-center py-4" style="color:var(--text-secondary)">Tidak ada data</td></tr>
                            @endforelse
                        </tbody>
                    </table>

                    @elseif(isset($data['verifications']))
                    <table class="data-table">
                        <thead>
                            <tr><th>No. Order</th><th>Pasien</th><th>Klinik</th><th>Diterima Oleh</th><th>Tanggal Terima</th><th>Kondisi</th></tr>
                        </thead>
                        <tbody>
                            @forelse($data['verifications'] as $v)
                            <tr>
                                <td><a href="{{ route('orders.show', $v->order) }}" class="text-primary" style="font-size:12px">{{ $v->order->order_number }}</a></td>
                                <td style="font-size:12px">{{ $v->order->patient_name }}</td>
                                <td style="font-size:12px">{{ $v->order->clinic->name }}</td>
                                <td style="font-size:12px;font-weight:500">{{ $v->received_by }}</td>
                                <td style="font-size:12px">{{ $v->received_date->format('d M Y') }}</td>
                                <td><span class="badge bg-success" style="font-size:10px">{{ $v->condition_label }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center py-4" style="color:var(--text-secondary)">Tidak ada data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Handle export links
document.getElementById('exportPdf').addEventListener('click', function(e) {
    e.preventDefault();
    const form = document.getElementById('reportForm');
    const params = new URLSearchParams(new FormData(form));
    params.set('export', 'pdf');
    window.location.href = '{{ route("reports.export.pdf") }}?' + params.toString();
});
document.getElementById('exportExcel').addEventListener('click', function(e) {
    e.preventDefault();
    const form = document.getElementById('reportForm');
    const params = new URLSearchParams(new FormData(form));
    params.set('export', 'excel');
    window.location.href = '{{ route("reports.export.excel") }}?' + params.toString();
});
</script>
@endpush
