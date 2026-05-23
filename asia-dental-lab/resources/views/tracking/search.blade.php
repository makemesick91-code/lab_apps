@extends('layouts.app')
@section('title', 'Cari Order')
@section('page-title', 'Tracking Order')
@section('breadcrumb', 'Tracking / Pencarian')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <i class="fa-solid fa-magnifying-glass text-primary"></i>
                <h6 class="card-header-title">Cari Status Order</h6>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('tracking.result') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px">Nomor Order</label>
                        <input type="text" name="order_number" class="form-control @error('order_number') is-invalid @enderror"
                            placeholder="Contoh: ADL-20240101-0001"
                            value="{{ old('order_number') }}" required autofocus>
                        @error('order_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fa-solid fa-magnifying-glass me-2"></i>Cari Status
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
