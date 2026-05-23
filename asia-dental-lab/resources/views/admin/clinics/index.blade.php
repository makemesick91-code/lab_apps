@extends('layouts.app')
@section('title', 'Klinik')
@section('page-title', 'Manajemen Klinik')
@section('breadcrumb', 'Admin / Klinik')

@section('content')
<div class="card mb-3">
    <div class="card-body p-3">
        <form method="GET" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control form-control-sm"
                    placeholder="Cari nama klinik, kode, kota..." value="{{ request('search') }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter me-1"></i> Filter</button>
                @if(request('search'))<a href="{{ route('admin.clinics.index') }}" class="btn btn-outline-secondary btn-sm ms-1">Reset</a>@endif
            </div>
        </form>
    </div>
</div>
<div class="page-header">
    <span style="font-size:13px;color:var(--text-secondary)">{{ $clinics->total() }} klinik</span>
    <a href="{{ route('admin.clinics.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-hospital-circle-plus me-2"></i>Tambah Klinik
    </a>
</div>
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr><th>Kode</th><th>Nama Klinik</th><th>Kota</th><th>Kontak</th><th>Total Order</th><th>Dokter</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($clinics as $clinic)
                    <tr>
                        <td style="font-size:12px;font-weight:700;color:var(--primary)">{{ $clinic->code }}</td>
                        <td>
                            <div style="font-size:13px;font-weight:600">{{ $clinic->name }}</div>
                            @if($clinic->address)<div style="font-size:11px;color:var(--text-secondary)">{{ Str::limit($clinic->address, 40) }}</div>@endif
                        </td>
                        <td style="font-size:13px">{{ $clinic->city ?? '-' }}</td>
                        <td>
                            @if($clinic->phone)<div style="font-size:12px"><i class="fa-solid fa-phone me-1 text-muted"></i>{{ $clinic->phone }}</div>@endif
                            @if($clinic->contact_person)<div style="font-size:11px;color:var(--text-secondary)">{{ $clinic->contact_person }}</div>@endif
                        </td>
                        <td class="text-center"><span class="badge bg-primary" style="font-size:12px">{{ $clinic->orders_count }}</span></td>
                        <td class="text-center"><span class="badge bg-info" style="font-size:12px">{{ $clinic->doctors_count }}</span></td>
                        <td><span class="badge {{ $clinic->is_active ? 'bg-success':'bg-secondary' }}" style="font-size:11px">{{ $clinic->is_active ? 'Aktif':'Nonaktif' }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.clinics.show', $clinic) }}" class="btn btn-sm btn-outline-info p-1 px-2" title="Detail">
                                    <i class="fa-solid fa-eye" style="font-size:12px"></i>
                                </a>
                                <a href="{{ route('admin.clinics.edit', $clinic) }}" class="btn btn-sm btn-outline-primary p-1 px-2" title="Edit">
                                    <i class="fa-solid fa-pen" style="font-size:12px"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.clinics.destroy', $clinic) }}"
                                    onsubmit="return confirm('Hapus klinik {{ $clinic->name }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger p-1 px-2">
                                        <i class="fa-solid fa-trash" style="font-size:12px"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-5" style="color:var(--text-secondary)">Belum ada data klinik</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($clinics->hasPages())
    <div class="card-footer p-3">{{ $clinics->links() }}</div>
    @endif
</div>
@endsection
