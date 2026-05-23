@extends('layouts.app')
@section('title', 'Detail Pengiriman '.$shipment->shipment_number)
@section('page-title', 'Detail Pengiriman')
@section('breadcrumb', 'Pengiriman / '.$shipment->shipment_number)

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0 fw-bold">{{ $shipment->shipment_number }}</h5>
                    @php
                        $sc = ['pending'=>'secondary','in_transit'=>'primary','delivered'=>'success','returned'=>'danger'];
                        $sl = ['pending'=>'Pending','in_transit'=>'Dalam Perjalanan','delivered'=>'Terkirim','returned'=>'Dikembalikan'];
                    @endphp
                    <span class="badge bg-{{ $sc[$shipment->status] ?? 'secondary' }} px-3 py-2" style="font-size:13px">
                        {{ $sl[$shipment->status] ?? $shipment->status }}
                    </span>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div style="font-size:11px;color:var(--text-secondary)">Order</div>
                        <a href="{{ route('orders.show', $shipment->order) }}" class="fw-bold" style="font-size:14px;color:var(--primary);text-decoration:none">
                            {{ $shipment->order->order_number }}
                        </a>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:var(--text-secondary)">Pasien</div>
                        <div style="font-size:14px;font-weight:500">{{ $shipment->order->patient_name }}</div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:var(--text-secondary)">Klinik Tujuan</div>
                        <div style="font-size:14px;font-weight:500">{{ $shipment->order->clinic->name }}</div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:var(--text-secondary)">Dokter</div>
                        <div style="font-size:14px;font-weight:500">{{ $shipment->order->doctor->name }}</div>
                    </div>
                    <div class="col-12"><hr class="my-0"></div>
                    <div class="col-md-4">
                        <div style="font-size:11px;color:var(--text-secondary)">Kurir</div>
                        <div style="font-size:14px;font-weight:700">{{ $shipment->courier }}</div>
                    </div>
                    <div class="col-md-4">
                        <div style="font-size:11px;color:var(--text-secondary)">No. Resi</div>
                        <div style="font-size:14px;font-weight:600">{{ $shipment->tracking_number ?? '-' }}</div>
                        @if($shipment->tracking_url)
                            <a href="{{ $shipment->tracking_url }}" target="_blank" style="font-size:11px;color:var(--primary)">
                                <i class="fa-solid fa-external-link me-1"></i>Cek Status
                            </a>
                        @endif
                    </div>
                    <div class="col-md-4">
                        <div style="font-size:11px;color:var(--text-secondary)">Tanggal Kirim</div>
                        <div style="font-size:14px;font-weight:600">{{ $shipment->shipped_date->format('d M Y') }}</div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:var(--text-secondary)">Dikirim Oleh</div>
                        <div style="font-size:13px;font-weight:500">{{ $shipment->shippedBy->name }}</div>
                    </div>
                    @if($shipment->notes)
                    <div class="col-12">
                        <div style="font-size:11px;color:var(--text-secondary)">Catatan</div>
                        <div style="font-size:13px">{{ $shipment->notes }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        @if($shipment->package_photo)
        <div class="card mb-3">
            <div class="card-header">
                <i class="fa-solid fa-image text-primary"></i>
                <h6 class="card-header-title">Foto Paket</h6>
            </div>
            <div class="card-body p-3">
                <img src="{{ asset('storage/'.$shipment->package_photo) }}"
                    style="max-width:300px;border-radius:8px;border:1px solid var(--border-color)">
            </div>
        </div>
        @endif

        @if($shipment->verification)
        <div class="card" style="border-color:#10b981">
            <div class="card-header" style="background:#d1fae5">
                <i class="fa-solid fa-circle-check text-success"></i>
                <h6 class="card-header-title text-success">Verifikasi Penerimaan</h6>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div style="font-size:11px;color:var(--text-secondary)">Diterima Oleh</div>
                        <div style="font-size:14px;font-weight:600">{{ $shipment->verification->received_by }}</div>
                    </div>
                    <div class="col-md-4">
                        <div style="font-size:11px;color:var(--text-secondary)">Tanggal Diterima</div>
                        <div style="font-size:14px;font-weight:600">{{ $shipment->verification->received_date->format('d M Y') }}</div>
                    </div>
                    <div class="col-md-4">
                        <div style="font-size:11px;color:var(--text-secondary)">Kondisi</div>
                        <div style="font-size:14px;font-weight:600">{{ $shipment->verification->condition_label }}</div>
                    </div>
                    @if($shipment->verification->notes)
                    <div class="col-12">
                        <div style="font-size:11px;color:var(--text-secondary)">Catatan</div>
                        <div style="font-size:13px">{{ $shipment->verification->notes }}</div>
                    </div>
                    @endif
                    @if($shipment->verification->signature_path)
                    <div class="col-md-6">
                        <div style="font-size:11px;color:var(--text-secondary);margin-bottom:4px">Tanda Tangan</div>
                        <img src="{{ asset('storage/'.$shipment->verification->signature_path) }}"
                            style="max-height:80px;border:1px solid var(--border-color);border-radius:6px;background:white;padding:4px">
                    </div>
                    @endif
                    @if($shipment->verification->photo_path)
                    <div class="col-md-6">
                        <div style="font-size:11px;color:var(--text-secondary);margin-bottom:4px">Foto Penerimaan</div>
                        <img src="{{ asset('storage/'.$shipment->verification->photo_path) }}"
                            style="max-width:150px;border-radius:6px;border:1px solid var(--border-color)">
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">
                <i class="fa-solid fa-bolt text-primary"></i>
                <h6 class="card-header-title">Aksi</h6>
            </div>
            <div class="card-body p-3 d-flex flex-column gap-2">
                <a href="{{ route('orders.show', $shipment->order) }}" class="btn btn-outline-primary btn-sm">
                    <i class="fa-solid fa-clipboard-list me-2"></i>Lihat Order
                </a>
                @if(!$shipment->verification && (auth()->user()->isAdmin() || auth()->user()->isKlinik()))
                <a href="{{ route('verifications.form', $shipment->order) }}" class="btn btn-success btn-sm">
                    <i class="fa-solid fa-circle-check me-2"></i>Verifikasi Penerimaan
                </a>
                @endif
                @if(auth()->user()->isAdmin() || auth()->user()->isStaffPengiriman())
                <a href="{{ route('shipments.edit', $shipment) }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fa-solid fa-pen me-2"></i>Edit Pengiriman
                </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
