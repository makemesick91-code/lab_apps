@extends('layouts.app')
@section('title', 'Dokter')
@section('page-title', 'Manajemen Dokter')
@section('breadcrumb', 'Admin / Dokter')

@section('content')
<div class="card mb-3">
    <div class="card-body p-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm"
                    placeholder="Cari nama, kode dokter..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="clinic_id" class="form-select form-select-sm">
                    <option value="">Semua Klinik</option>
                    @foreach($clinics as $clinic)
                        <option value="{{ $clinic->id }}" {{ request('clinic_id')==$clinic->id ? 'selected':'' }}>{{ $clinic->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter me-1"></i>Filter</button>
                @if(request()->hasAny(['search','clinic_id']))
                    <a href="{{ route('admin.doctors.index') }}" class="btn btn-outline-secondary btn-sm ms-1">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>
<div class="page-header">
    <span style="font-size:13px;color:var(--text-secondary)">{{ $doctors->total() }} dokter</span>
    <a href="{{ route('admin.doctors.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-user-doctor me-2"></i>Tambah Dokter
    </a>
</div>
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr><th>Kode</th><th>Nama Dokter</th><th>Klinik</th><th>Spesialisasi</th><th>Kontak</th><th>Order</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($doctors as $doctor)
                    <tr>
                        <td style="font-size:12px;font-weight:700;color:var(--primary)">{{ $doctor->code }}</td>
                        <td style="font-size:13px;font-weight:500">{{ $doctor->name }}</td>
                        <td style="font-size:13px">{{ $doctor->clinic->name }}</td>
                        <td style="font-size:12px;color:var(--text-secondary)">{{ $doctor->specialization ?? '-' }}</td>
                        <td>
                            @if($doctor->phone)<div style="font-size:12px">{{ $doctor->phone }}</div>@endif
                            @if($doctor->email)<div style="font-size:11px;color:var(--text-secondary)">{{ $doctor->email }}</div>@endif
                        </td>
                        <td class="text-center"><span class="badge bg-primary" style="font-size:12px">{{ $doctor->orders_count }}</span></td>
                        <td><span class="badge {{ $doctor->is_active ? 'bg-success':'bg-secondary' }}" style="font-size:11px">{{ $doctor->is_active ? 'Aktif':'Nonaktif' }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.doctors.edit', $doctor) }}" class="btn btn-sm btn-outline-primary p-1 px-2">
                                    <i class="fa-solid fa-pen" style="font-size:12px"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.doctors.destroy', $doctor) }}"
                                    onsubmit="return confirm('Hapus dokter {{ $doctor->name }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger p-1 px-2">
                                        <i class="fa-solid fa-trash" style="font-size:12px"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-5" style="color:var(--text-secondary)">Belum ada data dokter</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($doctors->hasPages())
    <div class="card-footer p-3">{{ $doctors->links() }}</div>
    @endif
</div>
@endsection
