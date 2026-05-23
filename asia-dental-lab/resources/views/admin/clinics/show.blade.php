@extends('layouts.app')
@section('title', $clinic->name)
@section('page-title', 'Detail Klinik')
@section('breadcrumb', 'Admin / Klinik / '.$clinic->name)

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-body p-4 text-center">
                <div style="width:72px;height:72px;background:linear-gradient(135deg,#1565C0,#42A5F5);border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:30px;margin:0 auto 16px">
                    🏥
                </div>
                <h5 class="fw-bold mb-1" style="color:var(--text-primary)">{{ $clinic->name }}</h5>
                <div class="badge bg-primary mb-3" style="font-size:12px">{{ $clinic->code }}</div>
                <span class="badge {{ $clinic->is_active ? 'bg-success':'bg-secondary' }}">{{ $clinic->is_active ? 'Aktif':'Nonaktif' }}</span>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <i class="fa-solid fa-circle-info text-primary"></i>
                <h6 class="card-header-title">Informasi</h6>
            </div>
            <div class="card-body p-3">
                @if($clinic->address)
                <div class="mb-2"><div style="font-size:11px;color:var(--text-secondary)">Alamat</div><div style="font-size:13px">{{ $clinic->address }}, {{ $clinic->city }}</div></div>
                @endif
                @if($clinic->phone)
                <div class="mb-2"><div style="font-size:11px;color:var(--text-secondary)">Telepon</div><div style="font-size:13px">{{ $clinic->phone }}</div></div>
                @endif
                @if($clinic->email)
                <div class="mb-2"><div style="font-size:11px;color:var(--text-secondary)">Email</div><div style="font-size:13px">{{ $clinic->email }}</div></div>
                @endif
                @if($clinic->contact_person)
                <div class="mb-2"><div style="font-size:11px;color:var(--text-secondary)">Contact Person</div><div style="font-size:13px">{{ $clinic->contact_person }} ({{ $clinic->contact_phone }})</div></div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="row g-3 mb-3">
            <div class="col-4">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#dbeafe;color:#1d4ed8"><i class="fa-solid fa-clipboard-list"></i></div>
                    <div class="stat-info"><div class="label">Total Order</div><div class="value">{{ $clinic->orders->count() }}</div></div>
                </div>
            </div>
            <div class="col-4">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#d1fae5;color:#059669"><i class="fa-solid fa-circle-check"></i></div>
                    <div class="stat-info"><div class="label">Selesai</div><div class="value">{{ $clinic->orders->where('status','sudah_diterima')->count() }}</div></div>
                </div>
            </div>
            <div class="col-4">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#fef3c7;color:#d97706"><i class="fa-solid fa-user-doctor"></i></div>
                    <div class="stat-info"><div class="label">Dokter</div><div class="value">{{ $clinic->doctors->count() }}</div></div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-user-doctor text-primary"></i>
                    <h6 class="card-header-title">Dokter ({{ $clinic->doctors->count() }})</h6>
                </div>
                <a href="{{ route('admin.doctors.create') }}" class="btn btn-sm btn-outline-primary" style="font-size:12px">
                    <i class="fa-solid fa-plus me-1"></i>Tambah
                </a>
            </div>
            <div class="card-body p-0">
                <table class="data-table">
                    <thead><tr><th>Kode</th><th>Nama</th><th>Spesialisasi</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($clinic->doctors as $doctor)
                        <tr>
                            <td style="font-size:12px;font-weight:700;color:var(--primary)">{{ $doctor->code }}</td>
                            <td style="font-size:13px">{{ $doctor->name }}</td>
                            <td style="font-size:12px;color:var(--text-secondary)">{{ $doctor->specialization ?? '-' }}</td>
                            <td><span class="badge {{ $doctor->is_active ? 'bg-success':'bg-secondary' }}" style="font-size:10px">{{ $doctor->is_active ? 'Aktif':'Nonaktif' }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-3" style="color:var(--text-secondary);font-size:13px">Belum ada dokter</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <i class="fa-solid fa-clipboard-list text-primary"></i>
                <h6 class="card-header-title">Order Terbaru</h6>
            </div>
            <div class="card-body p-0">
                <table class="data-table">
                    <thead><tr><th>No. Order</th><th>Pasien</th><th>Jenis</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($clinic->orders->take(8) as $order)
                        <tr>
                            <td><a href="{{ route('orders.show', $order) }}" class="text-primary fw-semibold" style="font-size:12px;text-decoration:none">{{ $order->order_number }}</a></td>
                            <td style="font-size:13px">{{ $order->patient_name }}</td>
                            <td style="font-size:12px">{{ $order->product_type_label }}</td>
                            <td><span class="badge badge-{{ $order->status }}" style="font-size:10px">{{ $order->status_label }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-3" style="color:var(--text-secondary);font-size:13px">Belum ada order</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="mt-3 d-flex gap-2">
    <a href="{{ route('admin.clinics.edit', $clinic) }}" class="btn btn-primary">
        <i class="fa-solid fa-pen me-2"></i>Edit Klinik
    </a>
    <a href="{{ route('admin.clinics.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>
@endsection
