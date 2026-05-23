@extends('layouts.app')
@section('title', 'Pengiriman')
@section('page-title', 'Manajemen Pengiriman')
@section('breadcrumb', 'Pengiriman / Daftar')

@section('content')
<div class="card mb-3">
    <div class="card-body p-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm"
                    placeholder="Cari no. pengiriman, resi, no. order..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status')=='pending' ? 'selected':'' }}>Pending</option>
                    <option value="in_transit" {{ request('status')=='in_transit' ? 'selected':'' }}>Dalam Perjalanan</option>
                    <option value="delivered" {{ request('status')=='delivered' ? 'selected':'' }}>Terkirim</option>
                    <option value="returned" {{ request('status')=='returned' ? 'selected':'' }}>Dikembalikan</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="courier" class="form-select form-select-sm">
                    <option value="">Semua Kurir</option>
                    @foreach($couriers as $courier)
                        <option value="{{ $courier }}" {{ request('courier')==$courier ? 'selected':'' }}>{{ $courier }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="fa-solid fa-filter"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<div class="page-header">
    <span style="font-size:13px;color:var(--text-secondary)">{{ $shipments->total() }} pengiriman ditemukan</span>
    @if(auth()->user()->isAdmin() || auth()->user()->isStaffPengiriman())
    <a href="{{ route('shipments.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus me-2"></i>Buat Pengiriman
    </a>
    @endif
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No. Pengiriman</th>
                        <th>No. Order / Pasien</th>
                        <th>Klinik</th>
                        <th>Kurir & Resi</th>
                        <th>Tanggal Kirim</th>
                        <th>Status</th>
                        <th>Verifikasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($shipments as $shipment)
                    <tr>
                        <td>
                            <a href="{{ route('shipments.show', $shipment) }}" class="fw-bold text-primary" style="font-size:13px;text-decoration:none">
                                {{ $shipment->shipment_number }}
                            </a>
                            <div style="font-size:11px;color:var(--text-secondary)">{{ $shipment->created_at->format('d M Y') }}</div>
                        </td>
                        <td>
                            <a href="{{ route('orders.show', $shipment->order) }}" class="fw-semibold" style="font-size:13px;color:var(--primary)">
                                {{ $shipment->order->order_number }}
                            </a>
                            <div style="font-size:11px;color:var(--text-secondary)">{{ $shipment->order->patient_name }}</div>
                        </td>
                        <td style="font-size:13px">{{ $shipment->order->clinic->name }}</td>
                        <td>
                            <div style="font-size:13px;font-weight:500">{{ $shipment->courier }}</div>
                            @if($shipment->tracking_number)
                                <div style="font-size:11px;color:var(--text-secondary)">{{ $shipment->tracking_number }}</div>
                            @endif
                        </td>
                        <td style="font-size:13px">{{ $shipment->shipped_date->format('d M Y') }}</td>
                        <td>
                            @php
                                $statusColors = ['pending'=>'secondary','in_transit'=>'primary','delivered'=>'success','returned'=>'danger'];
                                $statusLabels = ['pending'=>'Pending','in_transit'=>'Dalam Perjalanan','delivered'=>'Terkirim','returned'=>'Dikembalikan'];
                            @endphp
                            <span class="badge bg-{{ $statusColors[$shipment->status] ?? 'secondary' }}" style="font-size:11px">
                                {{ $statusLabels[$shipment->status] ?? $shipment->status }}
                            </span>
                        </td>
                        <td>
                            @if($shipment->verification)
                                <span class="badge bg-success" style="font-size:11px"><i class="fa-solid fa-check me-1"></i>Terverifikasi</span>
                            @else
                                <span class="badge bg-warning text-dark" style="font-size:11px">Belum</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('shipments.show', $shipment) }}" class="btn btn-sm btn-outline-primary p-1 px-2">
                                    <i class="fa-solid fa-eye" style="font-size:12px"></i>
                                </a>
                                @if(!$shipment->verification && (auth()->user()->isAdmin() || auth()->user()->isKlinik()))
                                <a href="{{ route('verifications.form', $shipment->order) }}" class="btn btn-sm btn-success p-1 px-2" title="Verifikasi">
                                    <i class="fa-solid fa-circle-check" style="font-size:12px"></i>
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-5" style="color:var(--text-secondary)">
                        <i class="fa-solid fa-truck fa-2x mb-2 d-block"></i>Belum ada data pengiriman
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($shipments->hasPages())
    <div class="card-footer p-3">{{ $shipments->links() }}</div>
    @endif
</div>
@endsection
