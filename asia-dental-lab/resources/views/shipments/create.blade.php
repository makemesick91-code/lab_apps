@extends('layouts.app')
@section('title', 'Buat Pengiriman')
@section('page-title', 'Buat Pengiriman')
@section('breadcrumb', 'Pengiriman / Buat Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <form method="POST" action="{{ route('shipments.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="card mb-3">
                <div class="card-header">
                    <i class="fa-solid fa-truck text-primary"></i>
                    <h6 class="card-header-title">Detail Pengiriman</h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="font-size:13px">Order <span class="text-danger">*</span></label>
                            @if($order)
                                <input type="hidden" name="order_id" value="{{ $order->id }}">
                                <div class="p-3 rounded-2" style="background:var(--body-bg);border:1px solid var(--border-color)">
                                    <div style="font-size:14px;font-weight:700;color:var(--primary)">{{ $order->order_number }}</div>
                                    <div style="font-size:13px">Pasien: {{ $order->patient_name }}</div>
                                    <div style="font-size:12px;color:var(--text-secondary)">Klinik: {{ $order->clinic->name }} | Dokter: {{ $order->doctor->name }}</div>
                                </div>
                            @else
                                <select name="order_id" class="form-select select2 @error('order_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Order Siap Kirim --</option>
                                    @foreach($readyOrders as $readyOrder)
                                        <option value="{{ $readyOrder->id }}" {{ old('order_id') == $readyOrder->id ? 'selected' : '' }}>
                                            {{ $readyOrder->order_number }} - {{ $readyOrder->patient_name }} ({{ $readyOrder->clinic->name }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('order_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">Kurir <span class="text-danger">*</span></label>
                            <select name="courier" class="form-select @error('courier') is-invalid @enderror" required>
                                <option value="">-- Pilih Kurir --</option>
                                @foreach($couriers as $courier)
                                    <option value="{{ $courier }}" {{ old('courier') == $courier ? 'selected' : '' }}>{{ $courier }}</option>
                                @endforeach
                                <option value="lainnya">Kurir Lainnya...</option>
                            </select>
                            @error('courier') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">Nomor Resi</label>
                            <input type="text" name="tracking_number" class="form-control"
                                value="{{ old('tracking_number') }}" placeholder="Nomor resi pengiriman">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">Tanggal Kirim <span class="text-danger">*</span></label>
                            <input type="date" name="shipped_date" class="form-control @error('shipped_date') is-invalid @enderror"
                                value="{{ old('shipped_date', date('Y-m-d')) }}" required>
                            @error('shipped_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">Link Tracking (Opsional)</label>
                            <input type="url" name="tracking_url" class="form-control"
                                value="{{ old('tracking_url') }}" placeholder="https://...">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="font-size:13px">Catatan</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Catatan pengiriman...">{{ old('notes') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="font-size:13px">Foto Paket</label>
                            <input type="file" name="package_photo" class="form-control" accept="image/*">
                            <div style="font-size:12px;color:var(--text-secondary);margin-top:4px">Upload foto paket sebelum dikirim (opsional)</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-truck me-2"></i>Proses Pengiriman
                </button>
                <a href="{{ route('shipments.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
