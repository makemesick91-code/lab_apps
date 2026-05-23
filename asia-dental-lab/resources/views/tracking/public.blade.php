<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracking Order {{ $order->order_number }} - Asia Dental Lab</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: linear-gradient(135deg, #f0f4f8 0%, #e8f0fe 100%); min-height: 100vh; padding: 20px; }
        .container { max-width: 640px; }
        .header-card { background: linear-gradient(135deg, #0D47A1, #1976D2); color: white; border-radius: 16px; padding: 24px; margin-bottom: 20px; }
        .info-card { background: white; border-radius: 16px; padding: 20px; margin-bottom: 16px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); }
        .info-row { display: flex; gap: 8px; padding: 8px 0; border-bottom: 1px solid #f1f5f9; font-size: 13px; }
        .info-row:last-child { border-bottom: none; }
        .info-label { width: 130px; flex-shrink: 0; color: #64748b; }
        .info-value { color: #1a202c; font-weight: 500; }
        .status-badge { display: inline-block; padding: 6px 16px; border-radius: 20px; font-size: 12px; font-weight: 700; }
        .timeline { position: relative; padding-left: 24px; }
        .timeline::before { content:''; position:absolute; left:8px; top:0; bottom:0; width:2px; background:#e2e8f0; }
        .timeline-item { position: relative; margin-bottom: 16px; }
        .timeline-dot { position:absolute; left:-24px; top:4px; width:16px; height:16px; border-radius:50%; border:3px solid white; box-shadow:0 0 0 2px #1565C0; }
        .timeline-dot.active { background:#1565C0; }
        .timeline-dot.completed { background:#10b981; box-shadow:0 0 0 2px #10b981; }
        .timeline-time { font-size:11px; color:#64748b; }
        .timeline-title { font-size:13px; font-weight:600; color:#1a202c; }
        .timeline-notes { font-size:12px; color:#64748b; }
    </style>
</head>
<body>
<div class="container mx-auto">
    <!-- Header -->
    <div class="header-card">
        <div class="d-flex align-items-center gap-3 mb-3">
            <div style="width:48px;height:48px;background:rgba(255,255,255,0.2);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px">
                🦷
            </div>
            <div>
                <div style="font-size:14px;opacity:0.8">Asia Dental Lab</div>
                <div style="font-size:13px;opacity:0.7">Public Tracking</div>
            </div>
        </div>
        <div style="font-size:24px;font-weight:700">{{ $order->order_number }}</div>
        <div style="font-size:13px;opacity:0.85;margin-top:4px">{{ $order->order_date->format('d M Y') }}</div>
        <div class="mt-2">
            @php
                $statusBg = [
                    'menunggu'=>'rgba(255,255,255,0.2)', 'diproses'=>'rgba(255,255,255,0.25)',
                    'finishing'=>'rgba(255,255,255,0.2)', 'siap_dikirim'=>'rgba(255,200,0,0.3)',
                    'sudah_dikirim'=>'rgba(255,255,255,0.2)', 'sudah_diterima'=>'rgba(16,185,129,0.4)',
                ];
            @endphp
            <span style="background:{{ $statusBg[$order->status] ?? 'rgba(255,255,255,0.2)' }};color:white;padding:6px 16px;border-radius:20px;font-size:13px;font-weight:600">
                {{ $order->status_label }}
            </span>
        </div>
    </div>

    <!-- Order Info -->
    <div class="info-card">
        <div style="font-size:14px;font-weight:700;color:#0D47A1;margin-bottom:12px">
            <i class="fa-solid fa-circle-info me-2"></i>Informasi Order
        </div>
        <div class="info-row"><span class="info-label">Pasien</span><span class="info-value">{{ $order->patient_name }}</span></div>
        <div class="info-row"><span class="info-label">Klinik</span><span class="info-value">{{ $order->clinic->name }}</span></div>
        <div class="info-row"><span class="info-label">Dokter</span><span class="info-value">{{ $order->doctor->name }}</span></div>
        <div class="info-row"><span class="info-label">Jenis Model</span><span class="info-value">{{ $order->product_type_label }}</span></div>
        @if($order->shade)
        <div class="info-row"><span class="info-label">Shade</span><span class="info-value">{{ $order->shade }}</span></div>
        @endif
        <div class="info-row"><span class="info-label">Deadline</span>
            <span class="info-value" style="color:{{ $order->is_overdue ? '#dc2626':'' }}">{{ $order->deadline->format('d M Y') }}</span>
        </div>
    </div>

    <!-- Shipment Info -->
    @if($order->shipment)
    <div class="info-card">
        <div style="font-size:14px;font-weight:700;color:#0D47A1;margin-bottom:12px">
            <i class="fa-solid fa-truck me-2"></i>Informasi Pengiriman
        </div>
        <div class="info-row"><span class="info-label">Kurir</span><span class="info-value">{{ $order->shipment->courier }}</span></div>
        @if($order->shipment->tracking_number)
        <div class="info-row"><span class="info-label">No. Resi</span><span class="info-value fw-bold">{{ $order->shipment->tracking_number }}</span></div>
        @endif
        <div class="info-row"><span class="info-label">Tanggal Kirim</span><span class="info-value">{{ $order->shipment->shipped_date->format('d M Y') }}</span></div>
        @if($order->shipment->tracking_url)
        <div class="info-row"><span class="info-label">Cek Resi</span>
            <a href="{{ $order->shipment->tracking_url }}" target="_blank" class="info-value" style="color:#1565C0">
                <i class="fa-solid fa-external-link me-1"></i>Klik di sini
            </a>
        </div>
        @endif
    </div>
    @endif

    <!-- Verification Info -->
    @if($order->verification)
    <div class="info-card" style="border:1px solid #10b981">
        <div style="font-size:14px;font-weight:700;color:#059669;margin-bottom:12px">
            <i class="fa-solid fa-circle-check me-2"></i>Sudah Diterima
        </div>
        <div class="info-row"><span class="info-label">Diterima Oleh</span><span class="info-value">{{ $order->verification->received_by }}</span></div>
        <div class="info-row"><span class="info-label">Tanggal</span><span class="info-value">{{ $order->verification->received_date->format('d M Y') }}</span></div>
        <div class="info-row"><span class="info-label">Kondisi</span><span class="info-value">{{ $order->verification->condition_label }}</span></div>
    </div>
    @endif

    <!-- Verification Button -->
    @if($order->status === 'sudah_dikirim' && !$order->verification)
    <div class="info-card text-center">
        <div style="font-size:14px;font-weight:600;color:#d97706;margin-bottom:12px">
            <i class="fa-solid fa-triangle-exclamation me-2"></i>Belum Diverifikasi
        </div>
        <p style="font-size:13px;color:#64748b">Apakah Anda sudah menerima paket ini?</p>
        <a href="{{ route('verifications.public.form', $order->order_number) }}"
            class="btn" style="background:#1565C0;color:white;border-radius:10px;padding:10px 24px;font-weight:600">
            <i class="fa-solid fa-circle-check me-2"></i>Konfirmasi Penerimaan
        </a>
    </div>
    @endif

    <!-- Timeline -->
    <div class="info-card">
        <div style="font-size:14px;font-weight:700;color:#0D47A1;margin-bottom:16px">
            <i class="fa-solid fa-timeline me-2"></i>Riwayat Proses
        </div>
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

    <div class="text-center mt-3" style="font-size:12px;color:#94a3b8">
        &copy; {{ date('Y') }} Asia Dental Lab Tracking System
    </div>
</div>
</body>
</html>
