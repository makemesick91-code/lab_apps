@extends('layouts.app')
@section('title', 'Edit Pengiriman')
@section('page-title', 'Edit Pengiriman')
@section('breadcrumb', 'Pengiriman / '.$shipment->shipment_number.' / Edit')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">
                <i class="fa-solid fa-truck text-primary"></i>
                <h6 class="card-header-title">Edit: {{ $shipment->shipment_number }}</h6>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('shipments.update', $shipment) }}" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">Kurir <span class="text-danger">*</span></label>
                            <select name="courier" class="form-select" required>
                                @foreach($couriers as $courier)
                                    <option value="{{ $courier }}" {{ $shipment->courier==$courier ? 'selected':'' }}>{{ $courier }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">Nomor Resi</label>
                            <input type="text" name="tracking_number" class="form-control" value="{{ $shipment->tracking_number }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">Tanggal Kirim</label>
                            <input type="date" name="shipped_date" class="form-control" value="{{ $shipment->shipped_date->format('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">Link Tracking</label>
                            <input type="url" name="tracking_url" class="form-control" value="{{ $shipment->tracking_url }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="font-size:13px">Catatan</label>
                            <textarea name="notes" class="form-control" rows="2">{{ $shipment->notes }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="font-size:13px">Update Foto Paket</label>
                            <input type="file" name="package_photo" class="form-control" accept="image/*">
                            @if($shipment->package_photo)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/'.$shipment->package_photo) }}" style="height:60px;border-radius:6px">
                                    <small class="ms-2 text-muted">Foto saat ini</small>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Perubahan
                        </button>
                        <a href="{{ route('shipments.show', $shipment) }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
