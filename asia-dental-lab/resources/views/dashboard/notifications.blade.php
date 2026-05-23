@extends('layouts.app')
@section('title', 'Notifikasi')
@section('page-title', 'Notifikasi')
@section('breadcrumb', 'Dashboard / Notifikasi')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-bell text-primary"></i>
                    <h6 class="card-header-title">Semua Notifikasi</h6>
                </div>
                <span style="font-size:13px;color:var(--text-secondary)">{{ $notifications->total() }} notifikasi</span>
            </div>
            <div class="card-body p-0">
                @forelse($notifications as $notification)
                <div class="d-flex gap-3 p-3 border-bottom {{ $notification->read_at ? '' : 'bg-primary bg-opacity-10' }}">
                    <div style="width:36px;height:36px;border-radius:8px;background:#dbeafe;color:#1d4ed8;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0">
                        <i class="fa-solid fa-bell"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div style="font-size:13px;font-weight:500;color:var(--text-primary)">
                            {{ $notification->data['message'] ?? 'Notifikasi baru' }}
                        </div>
                        <div style="font-size:11px;color:var(--text-secondary)">
                            {{ $notification->created_at->diffForHumans() }}
                        </div>
                    </div>
                    @if(!$notification->read_at)
                    <div style="width:8px;height:8px;border-radius:50%;background:#1565C0;flex-shrink:0;margin-top:6px"></div>
                    @endif
                </div>
                @empty
                <div class="text-center py-5" style="color:var(--text-secondary)">
                    <i class="fa-solid fa-bell-slash fa-3x mb-3 d-block" style="opacity:0.3"></i>
                    <div style="font-size:14px">Belum ada notifikasi</div>
                </div>
                @endforelse
            </div>
            @if($notifications->hasPages())
            <div class="card-footer p-3">{{ $notifications->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
