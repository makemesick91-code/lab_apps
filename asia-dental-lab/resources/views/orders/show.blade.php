@extends('layouts.app')
@section('title', 'Detail Order '.$order->order_number)
@section('page-title', 'Detail Order')
@section('breadcrumb', 'Order / '.$order->order_number)

@push('styles')
<style>
.info-row { display: flex; padding: 8px 0; border-bottom: 1px solid var(--border-color); font-size: 13px; }
.info-row:last-child { border-bottom: none; }
.info-label { width: 160px; flex-shrink: 0; color: var(--text-secondary); font-weight: 500; }
.info-value { color: var(--text-primary); font-weight: 500; }
</style>
@endpush

@section('content')
<div class="row g-3">
    <!-- Left Column -->
    <div class="col-lg-8">
        <!-- Order Header Card -->
        <div class="card mb-3">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <h4 class="mb-0 fw-bold" style="color:var(--text-primary)">{{ $order->order_number }}</h4>
                            <span class="badge badge-{{ $order->priority }} text-uppercase" style="font-size:11px">{{ $order->priority }}</span>
                        </div>
                        <div style="font-size:13px;color:var(--text-secondary)">
                            Dibuat: {{ $order->created_at->format('d M Y, H:i') }} oleh {{ $order->createdBy->name }}
                        </div>
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        <span class="badge badge-{{ $order->status }} px-3 py-2" style="font-size:13px">
                            {{ $order->status_label }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Grid -->
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">
                        <i class="fa-solid fa-hospital text-primary"></i>
                        <h6 class="card-header-title">Informasi Klinik</h6>
                    </div>
                    <div class="card-body p-3">
                        <div class="info-row"><span class="info-label">Klinik</span><span class="info-value">{{ $order->clinic->name }}</span></div>
                        <div class="info-row"><span class="info-label">Dokter</span><span class="info-value">{{ $order->doctor->name }}</span></div>
                        <div class="info-row"><span class="info-label">Pasien</span><span class="info-value">{{ $order->patient_name }}</span></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">
                        <i class="fa-solid fa-tooth text-primary"></i>
                        <h6 class="card-header-title">Spesifikasi Model</h6>
                    </div>
                    <div class="card-body p-3">
                        <div class="info-row"><span class="info-label">Jenis Model</span><span class="info-value">{{ $order->product_type_label }}</span></div>
                        <div class="info-row"><span class="info-label">Shade / Warna</span><span class="info-value">{{ $order->shade ?? '-' }}</span></div>
                        <div class="info-row"><span class="info-label">Jumlah</span><span class="info-value">{{ $order->quantity }} unit</span></div>
                        @if($order->teeth_positions)
                        <div class="info-row"><span class="info-label">Posisi Gigi</span><span class="info-value">{{ $order->teeth_positions }}</span></div>
                        @endif
                        @if($order->price)
                        <div class="info-row"><span class="info-label">Harga</span><span class="info-value">Rp {{ number_format($order->price, 0, ',', '.') }}</span></div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">
                        <i class="fa-solid fa-calendar text-primary"></i>
                        <h6 class="card-header-title">Jadwal</h6>
                    </div>
                    <div class="card-body p-3">
                        <div class="info-row"><span class="info-label">Tanggal Order</span><span class="info-value">{{ $order->order_date->format('d M Y') }}</span></div>
                        <div class="info-row">
                            <span class="info-label">Deadline</span>
                            <span class="info-value" style="color:{{ $order->is_overdue ? '#dc2626' : 'var(--text-primary)' }}">
                                {{ $order->deadline->format('d M Y') }}
                                @if($order->is_overdue) <span class="badge bg-danger ms-1" style="font-size:10px">Terlambat</span> @endif
                            </span>
                        </div>
                        @if($order->started_at)
                        <div class="info-row"><span class="info-label">Mulai Proses</span><span class="info-value">{{ $order->started_at->format('d M Y, H:i') }}</span></div>
                        @endif
                        @if($order->finished_at)
                        <div class="info-row"><span class="info-label">Selesai</span><span class="info-value">{{ $order->finished_at->format('d M Y, H:i') }}</span></div>
                        @endif
                        @if($order->shipped_at)
                        <div class="info-row"><span class="info-label">Dikirim</span><span class="info-value">{{ $order->shipped_at->format('d M Y, H:i') }}</span></div>
                        @endif
                        @if($order->received_at)
                        <div class="info-row"><span class="info-label">Diterima</span><span class="info-value">{{ $order->received_at->format('d M Y, H:i') }}</span></div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">
                        <i class="fa-solid fa-note-sticky text-primary"></i>
                        <h6 class="card-header-title">Catatan</h6>
                    </div>
                    <div class="card-body p-3">
                        <div style="font-size:13px;color:var(--text-primary)">
                            {{ $order->special_notes ?: 'Tidak ada catatan khusus.' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Photos -->
        @if($order->images->count() > 0)
        <div class="card mb-3">
            <div class="card-header justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-images text-primary"></i>
                    <h6 class="card-header-title">Foto Model ({{ $order->images->count() }})</h6>
                </div>
            </div>
            <div class="card-body p-3">
                <div class="d-flex flex-wrap gap-2">
                    @foreach($order->images as $image)
                    <div class="position-relative">
                        <a href="{{ asset('storage/'.$image->image_path) }}" target="_blank">
                            <img src="{{ asset('storage/'.$image->image_path) }}"
                                style="width:100px;height:100px;object-fit:cover;border-radius:8px;border:1px solid var(--border-color)">
                        </a>
                        @if(!auth()->user()->isKlinik())
                        <form method="POST" action="{{ route('orders.images.delete', $image) }}" class="position-absolute top-0 end-0">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm p-0" style="width:20px;height:20px;font-size:10px;border-radius:50%;margin:3px"
                                onclick="return confirm('Hapus foto?')">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Shipment Info -->
        @if($order->shipment)
        <div class="card mb-3">
            <div class="card-header">
                <i class="fa-solid fa-truck text-primary"></i>
                <h6 class="card-header-title">Informasi Pengiriman</h6>
            </div>
            <div class="card-body p-3">
                <div class="row g-2">
                    <div class="col-md-4 col-6">
                        <div style="font-size:11px;color:var(--text-secondary)">No. Pengiriman</div>
                        <div style="font-size:13px;font-weight:600">{{ $order->shipment->shipment_number }}</div>
                    </div>
                    <div class="col-md-4 col-6">
                        <div style="font-size:11px;color:var(--text-secondary)">Kurir</div>
                        <div style="font-size:13px;font-weight:600">{{ $order->shipment->courier }}</div>
                    </div>
                    <div class="col-md-4 col-6">
                        <div style="font-size:11px;color:var(--text-secondary)">No. Resi</div>
                        <div style="font-size:13px;font-weight:600">{{ $order->shipment->tracking_number ?? '-' }}</div>
                    </div>
                    <div class="col-md-4 col-6">
                        <div style="font-size:11px;color:var(--text-secondary)">Tanggal Kirim</div>
                        <div style="font-size:13px;font-weight:600">{{ $order->shipment->shipped_date->format('d M Y') }}</div>
                    </div>
                </div>
                <a href="{{ route('shipments.show', $order->shipment) }}" class="btn btn-sm btn-outline-primary mt-3">
                    <i class="fa-solid fa-truck me-1"></i> Detail Pengiriman
                </a>
                @if(!$order->verification && (auth()->user()->isAdmin() || auth()->user()->isKlinik()))
                <a href="{{ route('verifications.form', $order) }}" class="btn btn-sm btn-success mt-3 ms-2">
                    <i class="fa-solid fa-circle-check me-1"></i> Verifikasi Penerimaan
                </a>
                @endif
            </div>
        </div>
        @endif

        <!-- Verification Info -->
        @if($order->verification)
        <div class="card mb-3" style="border-color:#10b981">
            <div class="card-header" style="background:#d1fae5">
                <i class="fa-solid fa-circle-check text-success"></i>
                <h6 class="card-header-title text-success">Verifikasi Penerimaan</h6>
            </div>
            <div class="card-body p-3">
                <div class="row g-2">
                    <div class="col-md-4 col-6">
                        <div style="font-size:11px;color:var(--text-secondary)">Diterima Oleh</div>
                        <div style="font-size:13px;font-weight:600">{{ $order->verification->received_by }}</div>
                    </div>
                    <div class="col-md-4 col-6">
                        <div style="font-size:11px;color:var(--text-secondary)">Tanggal Terima</div>
                        <div style="font-size:13px;font-weight:600">{{ $order->verification->received_date->format('d M Y') }}</div>
                    </div>
                    <div class="col-md-4 col-6">
                        <div style="font-size:11px;color:var(--text-secondary)">Kondisi</div>
                        <div style="font-size:13px;font-weight:600">{{ $order->verification->condition_label }}</div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Right Column -->
    <div class="col-lg-4">
        <!-- QR Code -->
        @if($order->qr_code)
        <div class="card mb-3 text-center">
            <div class="card-header">
                <i class="fa-solid fa-qrcode text-primary"></i>
                <h6 class="card-header-title">QR Code Tracking</h6>
            </div>
            <div class="card-body p-3">
                <img src="{{ asset('storage/'.$order->qr_code) }}" style="width:150px;height:150px">
                <div style="font-size:11px;color:var(--text-secondary);margin-top:8px">
                    Scan QR untuk tracking publik
                </div>
                <a href="{{ route('tracking.public', $order->order_number) }}" target="_blank"
                    class="btn btn-sm btn-outline-primary mt-2">
                    <i class="fa-solid fa-external-link me-1"></i> Buka Link Tracking
                </a>
            </div>
        </div>
        @endif

        <!-- Actions -->
        <div class="card mb-3">
            <div class="card-header">
                <i class="fa-solid fa-bolt text-primary"></i>
                <h6 class="card-header-title">Aksi</h6>
            </div>
            <div class="card-body p-3 d-flex flex-column gap-2">
                @if(!auth()->user()->isKlinik())
                <a href="{{ route('orders.edit', $order) }}" class="btn btn-outline-primary btn-sm">
                    <i class="fa-solid fa-pen me-2"></i>Edit Order
                </a>
                <a href="{{ route('orders.print', $order) }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                    <i class="fa-solid fa-print me-2"></i>Cetak Order
                </a>
                @endif

                @if($order->status === 'siap_dikirim' && (auth()->user()->isAdmin() || auth()->user()->isStaffPengiriman()))
                <a href="{{ route('shipments.create', ['order_id'=>$order->id]) }}" class="btn btn-warning btn-sm">
                    <i class="fa-solid fa-truck me-2"></i>Proses Pengiriman
                </a>
                @endif

                @if($order->status === 'sudah_dikirim' && !$order->verification)
                <a href="{{ route('verifications.form', $order) }}" class="btn btn-success btn-sm">
                    <i class="fa-solid fa-circle-check me-2"></i>Verifikasi Penerimaan
                </a>
                @endif

                @if(auth()->user()->isAdmin())
                <form method="POST" action="{{ route('orders.destroy', $order) }}"
                    onsubmit="return confirm('Yakin hapus order ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                        <i class="fa-solid fa-trash me-2"></i>Hapus Order
                    </button>
                </form>
                @endif
            </div>
        </div>

        <!-- Update Status -->
        @if(!auth()->user()->isKlinik())
        <div class="card mb-3">
            <div class="card-header">
                <i class="fa-solid fa-arrows-rotate text-primary"></i>
                <h6 class="card-header-title">Update Status</h6>
            </div>
            <div class="card-body p-3">
                <form method="POST" action="{{ route('orders.status', $order) }}">
                    @csrf @method('PATCH')
                    <div class="mb-2">
                        <select name="status" class="form-select form-select-sm" required>
                            @foreach(\App\Models\Order::$statusLabels as $val => $label)
                                <option value="{{ $val }}" {{ $order->status == $val ? 'selected':'' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <textarea name="notes" class="form-control form-control-sm" rows="2" placeholder="Catatan (opsional)..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">
                        Update Status
                    </button>
                </form>
            </div>
        </div>
        @endif

        <!-- Timeline -->
        <div class="card">
            <div class="card-header">
                <i class="fa-solid fa-timeline text-primary"></i>
                <h6 class="card-header-title">Riwayat Status</h6>
            </div>
            <div class="card-body p-3">
                <div class="timeline">
                    @forelse($order->tracking as $track)
                    <div class="timeline-item">
                        <div class="timeline-dot {{ $loop->first ? 'active' : 'completed' }}"></div>
                        <div class="timeline-time">{{ $track->created_at->format('d M Y, H:i') }}</div>
                        <div class="timeline-title">{{ $track->status_label }}</div>
                        @if($track->notes)
                            <div class="timeline-notes">{{ $track->notes }}</div>
                        @endif
                        <div class="timeline-notes">oleh: {{ $track->updatedBy->name ?? 'System' }}</div>
                    </div>
                    @empty
                    <div style="font-size:13px;color:var(--text-secondary)">Belum ada riwayat.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
