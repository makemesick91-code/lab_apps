@extends('layouts.app')
@section('title', 'Detail Verifikasi')
@section('page-title', 'Detail Verifikasi')
@section('breadcrumb', 'Verifikasi / Detail')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card mb-3" style="border-color:#10b981">
            <div class="card-header" style="background:#d1fae5">
                <i class="fa-solid fa-circle-check text-success"></i>
                <h6 class="card-header-title text-success">Penerimaan Terverifikasi</h6>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div style="font-size:11px;color:var(--text-secondary)">No. Order</div>
                        <a href="{{ route('orders.show', $verification->order) }}" class="fw-bold text-primary" style="font-size:14px">
                            {{ $verification->order->order_number }}
                        </a>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:var(--text-secondary)">Klinik</div>
                        <div style="font-size:14px;font-weight:600">{{ $verification->order->clinic->name }}</div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:var(--text-secondary)">Diterima Oleh</div>
                        <div style="font-size:14px;font-weight:600">{{ $verification->received_by }}</div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:var(--text-secondary)">Tanggal Diterima</div>
                        <div style="font-size:14px;font-weight:600">{{ $verification->received_date->format('d M Y') }}</div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:var(--text-secondary)">Kondisi</div>
                        <div style="font-size:14px;font-weight:600">{{ $verification->condition_label }}</div>
                    </div>
                    @if($verification->notes)
                    <div class="col-12">
                        <div style="font-size:11px;color:var(--text-secondary)">Catatan</div>
                        <div style="font-size:13px">{{ $verification->notes }}</div>
                    </div>
                    @endif
                    @if($verification->signature_path)
                    <div class="col-md-6">
                        <div style="font-size:11px;color:var(--text-secondary);margin-bottom:4px">Tanda Tangan</div>
                        <img src="{{ asset('storage/'.$verification->signature_path) }}"
                            style="max-height:100px;border:1px solid var(--border-color);border-radius:8px;background:white;padding:4px">
                    </div>
                    @endif
                    @if($verification->photo_path)
                    <div class="col-md-6">
                        <div style="font-size:11px;color:var(--text-secondary);margin-bottom:4px">Foto Penerimaan</div>
                        <img src="{{ asset('storage/'.$verification->photo_path) }}"
                            style="max-width:200px;border-radius:8px;border:1px solid var(--border-color)">
                    </div>
                    @endif
                </div>
            </div>
        </div>
        <a href="{{ route('verifications.index') }}" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>
@endsection
