@extends('layouts.app')
@section('title', 'Manajemen Order')
@section('page-title', 'Manajemen Order')
@section('breadcrumb', 'Order / Daftar')

@section('content')
<!-- Filter Bar -->
<div class="card mb-3">
    <div class="card-body p-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm"
                    placeholder="Cari no. order, pasien, dokter..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\Order::$statusLabels as $val => $label)
                        <option value="{{ $val }}" {{ request('status') == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="product_type" class="form-select form-select-sm">
                    <option value="">Semua Jenis</option>
                    @foreach(\App\Models\Order::$productTypeLabels as $val => $label)
                        <option value="{{ $val }}" {{ request('product_type') == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="priority" class="form-select form-select-sm">
                    <option value="">Semua Prioritas</option>
                    <option value="urgent" {{ request('priority')=='urgent' ? 'selected':'' }}>Urgent</option>
                    <option value="normal" {{ request('priority')=='normal' ? 'selected':'' }}>Normal</option>
                </select>
            </div>
            @if(!auth()->user()->isKlinik())
            <div class="col-md-2">
                <select name="clinic_id" class="form-select form-select-sm">
                    <option value="">Semua Klinik</option>
                    @foreach($clinics as $clinic)
                        <option value="{{ $clinic->id }}" {{ request('clinic_id')==$clinic->id ? 'selected':'' }}>{{ $clinic->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="fa-solid fa-filter"></i>
                </button>
            </div>
            @if(request()->hasAny(['search','status','product_type','priority','clinic_id']))
            <div class="col-md-1">
                <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm w-100">
                    <i class="fa-solid fa-xmark"></i>
                </a>
            </div>
            @endif
        </form>
    </div>
</div>

<!-- Action bar -->
<div class="page-header">
    <div>
        <span style="font-size:13px;color:var(--text-secondary)">
            {{ $orders->total() }} order ditemukan
        </span>
    </div>
    @if(!auth()->user()->isKlinik())
    <a href="{{ route('orders.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus me-2"></i>Order Baru
    </a>
    @endif
</div>

<!-- Orders Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th><a href="{{ request()->fullUrlWithQuery(['sort'=>'order_number','dir'=>request('sort')=='order_number'&&request('dir')=='asc'?'desc':'asc']) }}" class="text-decoration-none" style="color:inherit">
                            No. Order <i class="fa-solid fa-sort ms-1" style="opacity:0.5;font-size:10px"></i>
                        </a></th>
                        <th>Pasien / Dokter</th>
                        <th>Klinik</th>
                        <th>Jenis Model</th>
                        <th>Prioritas</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr class="{{ $order->is_overdue ? 'table-danger' : ($order->is_due_soon ? 'table-warning' : '') }}">
                        <td>
                            <a href="{{ route('orders.show', $order) }}" class="fw-bold text-primary" style="font-size:13px;text-decoration:none">
                                {{ $order->order_number }}
                            </a>
                            <div style="font-size:11px;color:var(--text-secondary)">{{ $order->order_date->format('d M Y') }}</div>
                        </td>
                        <td>
                            <div style="font-size:13px;font-weight:500">{{ $order->patient_name }}</div>
                            <div style="font-size:11px;color:var(--text-secondary)">
                                <i class="fa-solid fa-user-doctor me-1"></i>{{ $order->doctor->name }}
                            </div>
                        </td>
                        <td style="font-size:13px">{{ $order->clinic->name }}</td>
                        <td>
                            <span style="font-size:12px">{{ $order->product_type_label }}</span>
                            @if($order->shade)
                                <div style="font-size:11px;color:var(--text-secondary)">Shade: {{ $order->shade }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-{{ $order->priority }}" style="font-size:11px;text-transform:uppercase">
                                {{ $order->priority }}
                            </span>
                        </td>
                        <td>
                            <div style="font-size:12px;font-weight:500;color:{{ $order->is_overdue ? '#dc2626' : 'var(--text-primary)' }}">
                                {{ $order->deadline->format('d M Y') }}
                            </div>
                            @if($order->is_overdue)
                                <div style="font-size:10px;color:#dc2626"><i class="fa-solid fa-triangle-exclamation me-1"></i>Terlambat</div>
                            @elseif($order->is_due_soon)
                                <div style="font-size:10px;color:#d97706"><i class="fa-solid fa-clock me-1"></i>Segera</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-{{ $order->status }}" style="font-size:11px;padding:4px 10px">
                                {{ $order->status_label }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary p-1 px-2" title="Detail">
                                    <i class="fa-solid fa-eye" style="font-size:12px"></i>
                                </a>
                                @if(!auth()->user()->isKlinik())
                                <a href="{{ route('orders.edit', $order) }}" class="btn btn-sm btn-outline-secondary p-1 px-2" title="Edit">
                                    <i class="fa-solid fa-pen" style="font-size:12px"></i>
                                </a>
                                @endif
                                @if($order->status === 'siap_dikirim' && (auth()->user()->isAdmin() || auth()->user()->isStaffPengiriman()))
                                <a href="{{ route('shipments.create', ['order_id'=>$order->id]) }}" class="btn btn-sm btn-warning p-1 px-2" title="Kirim">
                                    <i class="fa-solid fa-truck" style="font-size:12px"></i>
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5" style="color:var(--text-secondary)">
                            <i class="fa-solid fa-inbox fa-2x mb-2 d-block"></i>
                            Tidak ada order yang ditemukan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($orders->hasPages())
    <div class="card-footer border-top p-3">
        {{ $orders->links() }}
    </div>
    @endif
</div>
@endsection
