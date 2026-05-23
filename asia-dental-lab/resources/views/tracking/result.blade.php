@extends('layouts.app')
@section('title', 'Hasil Tracking')
@section('page-title', 'Hasil Tracking')
@section('breadcrumb', 'Tracking / Hasil')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        @if(!$order)
        <div class="card">
            <div class="card-body p-4 text-center">
                <i class="fa-solid fa-circle-xmark fa-3x text-danger mb-3"></i>
                <h5>Order Tidak Ditemukan</h5>
                <p style="color:var(--text-secondary);font-size:13px">Nomor order tidak ditemukan dalam sistem.</p>
                <a href="{{ route('tracking.search') }}" class="btn btn-primary">Cari Lagi</a>
            </div>
        </div>
        @else
        <div class="card mb-3">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h4 class="fw-bold mb-1" style="color:var(--primary)">{{ $order->order_number }}</h4>
                        <div style="font-size:13px;color:var(--text-secondary)">{{ $order->order_date->format('d M Y') }}</div>
                    </div>
                    <span class="badge badge-{{ $order->status }} px-3 py-2" style="font-size:14px">
                        {{ $order->status_label }}
                    </span>
                </div>
                <hr>
                <div class="row g-2">
                    <div class="col-md-4 col-6">
                        <div style="font-size:11px;color:var(--text-secondary)">Pasien</div>
                        <div style="font-size:13px;font-weight:500">{{ $order->patient_name }}</div>
                    </div>
                    <div class="col-md-4 col-6">
                        <div style="font-size:11px;color:var(--text-secondary)">Klinik</div>
                        <div style="font-size:13px;font-weight:500">{{ $order->clinic->name }}</div>
                    </div>
                    <div class="col-md-4 col-6">
                        <div style="font-size:11px;color:var(--text-secondary)">Jenis Model</div>
                        <div style="font-size:13px;font-weight:500">{{ $order->product_type_label }}</div>
                    </div>
                    <div class="col-md-4 col-6">
                        <div style="font-size:11px;color:var(--text-secondary)">Deadline</div>
                        <div style="font-size:13px;font-weight:500;color:{{ $order->is_overdue ? '#dc2626':'inherit' }}">
                            {{ $order->deadline->format('d M Y') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <i class="fa-solid fa-timeline text-primary"></i>
                <h6 class="card-header-title">Riwayat Proses</h6>
            </div>
            <div class="card-body p-4">
                <div class="timeline">
                    @foreach($order->tracking as $track)
                    <div class="timeline-item">
                        <div class="timeline-dot {{ $loop->first ? 'active' : 'completed' }}"></div>
                        <div class="timeline-time">{{ $track->created_at->format('d M Y, H:i') }}</div>
                        <div class="timeline-title">{{ $track->status_label }}</div>
                        @if($track->notes)
                            <div class="timeline-notes">{{ $track->notes }}</div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="mt-3">
            <a href="{{ route('tracking.search') }}" class="btn btn-outline-secondary">
                <i class="fa-solid fa-arrow-left me-2"></i>Cari Lagi
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
