@extends('layouts.app')
@section('title', 'Pengguna')
@section('page-title', 'Manajemen Pengguna')
@section('breadcrumb', 'Admin / Pengguna')

@section('content')
<div class="card mb-3">
    <div class="card-body p-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm"
                    placeholder="Cari nama, email..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="role" class="form-select form-select-sm">
                    <option value="">Semua Role</option>
                    @foreach($roles as $val => $label)
                        <option value="{{ $val }}" {{ request('role')==$val ? 'selected':'' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status')=='active' ? 'selected':'' }}>Aktif</option>
                    <option value="inactive" {{ request('status')=='inactive' ? 'selected':'' }}>Nonaktif</option>
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary btn-sm w-100"><i class="fa-solid fa-filter"></i></button>
            </div>
        </form>
    </div>
</div>

<div class="page-header">
    <span style="font-size:13px;color:var(--text-secondary)">{{ $users->total() }} pengguna</span>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-user-plus me-2"></i>Tambah Pengguna
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Klinik</th>
                        <th>Login Terakhir</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $user->avatar_url }}" style="width:34px;height:34px;border-radius:8px;object-fit:cover">
                                <div>
                                    <div style="font-size:13px;font-weight:600">{{ $user->name }}</div>
                                    @if($user->phone)
                                        <div style="font-size:11px;color:var(--text-secondary)">{{ $user->phone }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td style="font-size:13px">{{ $user->email }}</td>
                        <td>
                            @php
                                $roleColors = ['admin'=>'danger','staff_produksi'=>'primary','staff_pengiriman'=>'warning','manajemen'=>'success','klinik'=>'info'];
                            @endphp
                            <span class="badge bg-{{ $roleColors[$user->role] ?? 'secondary' }}" style="font-size:11px">
                                {{ $user->role_label }}
                            </span>
                        </td>
                        <td style="font-size:13px">{{ $user->clinic?->name ?? '-' }}</td>
                        <td style="font-size:12px;color:var(--text-secondary)">{{ $user->last_login?->format('d M Y, H:i') ?? 'Belum pernah' }}</td>
                        <td>
                            <span class="badge {{ $user->is_active ? 'bg-success':'bg-secondary' }}" style="font-size:11px">
                                {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary p-1 px-2">
                                    <i class="fa-solid fa-pen" style="font-size:12px"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.users.toggle', $user) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $user->is_active ? 'btn-outline-warning':'btn-outline-success' }} p-1 px-2"
                                        title="{{ $user->is_active ? 'Nonaktifkan':'Aktifkan' }}">
                                        <i class="fa-solid {{ $user->is_active ? 'fa-ban':'fa-check' }}" style="font-size:12px"></i>
                                    </button>
                                </form>
                                @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                    onsubmit="return confirm('Hapus user {{ $user->name }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger p-1 px-2">
                                        <i class="fa-solid fa-trash" style="font-size:12px"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-5" style="color:var(--text-secondary)">Tidak ada pengguna</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($users->hasPages())
    <div class="card-footer p-3">{{ $users->links() }}</div>
    @endif
</div>
@endsection
