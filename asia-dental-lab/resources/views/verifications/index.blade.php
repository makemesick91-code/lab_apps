@extends('layouts.app')
@section('title', 'Verifikasi Penerimaan')
@section('page-title', 'Verifikasi Penerimaan')
@section('breadcrumb', 'Verifikasi / Daftar')

@section('content')
<div class="card mb-3">
    <div class="card-body p-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm"
                    placeholder="Cari no. order, pasien..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="condition" class="form-select form-select-sm">
                    <option value="">Semua Kondisi</option>
                    <option value="good" {{ request('condition')=='good' ? 'selected':'' }}>Baik</option>
                    <option value="damaged" {{ request('condition')=='damaged' ? 'selected':'' }}>Rusak</option>
                    <option value="incomplete" {{ request('condition')=='incomplete' ? 'selected':'' }}>Tidak Lengkap</option>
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

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No. Order</th>
                        <th>Pasien / Dokter</th>
                        <th>Klinik</th>
                        <th>Diterima Oleh</th>
                        <th>Tanggal Terima</th>
                        <th>Kondisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($verifications as $v)
                    <tr>
                        <td>
                            <a href="{{ route('orders.show', $v->order) }}" class="fw-bold text-primary" style="font-size:13px;text-decoration:none">
                                {{ $v->order->order_number }}
                            </a>
                        </td>
                        <td>
                            <div style="font-size:13px;font-weight:500">{{ $v->order->patient_name }}</div>
                            <div style="font-size:11px;color:var(--text-secondary)">{{ $v->order->doctor->name }}</div>
                        </td>
                        <td style="font-size:13px">{{ $v->order->clinic->name }}</td>
                        <td style="font-size:13px;font-weight:500">{{ $v->received_by }}</td>
                        <td style="font-size:13px">{{ $v->received_date->format('d M Y') }}</td>
                        <td>
                            @php
                                $condColors = ['good'=>'success','damaged'=>'danger','incomplete'=>'warning'];
                                $condLabels = ['good'=>'Baik','damaged'=>'Rusak','incomplete'=>'Tidak Lengkap'];
                            @endphp
                            <span class="badge bg-{{ $condColors[$v->condition] ?? 'secondary' }}" style="font-size:11px">
                                {{ $condLabels[$v->condition] ?? $v->condition }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('verifications.show', $v) }}" class="btn btn-sm btn-outline-primary p-1 px-2">
                                <i class="fa-solid fa-eye" style="font-size:12px"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-5" style="color:var(--text-secondary)">
                        <i class="fa-solid fa-circle-check fa-2x mb-2 d-block text-muted"></i>Belum ada verifikasi penerimaan
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($verifications->hasPages())
    <div class="card-footer p-3">{{ $verifications->links() }}</div>
    @endif
</div>
@endsection
