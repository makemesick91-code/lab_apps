<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order {{ $order->order_number }}</title>
    <style>
        * { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; padding: 0; }
        body { padding: 20px; color: #1a202c; font-size: 12px; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #0D47A1; padding-bottom: 12px; margin-bottom: 16px; }
        .logo-section h1 { font-size: 20px; color: #0D47A1; font-weight: 700; }
        .logo-section p { font-size: 11px; color: #64748b; }
        .order-number { font-size: 22px; font-weight: 700; color: #0D47A1; text-align: right; }
        .order-date { font-size: 11px; color: #64748b; text-align: right; }
        .section-title { background: #0D47A1; color: white; padding: 5px 10px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; margin: 12px 0 8px; border-radius: 4px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .info-item label { font-size: 10px; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; display: block; margin-bottom: 2px; }
        .info-item value { font-size: 13px; font-weight: 600; color: #1a202c; }
        .status-badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; background: #dbeafe; color: #1d4ed8; }
        .notes-box { border: 1px solid #e2e8f0; padding: 8px 12px; border-radius: 6px; font-size: 12px; color: #4a5568; min-height: 50px; }
        .footer { margin-top: 24px; border-top: 1px solid #e2e8f0; padding-top: 12px; display: flex; justify-content: space-between; }
        .signature-box { border: 1px solid #e2e8f0; width: 160px; height: 70px; border-radius: 6px; }
        .qr-section { text-align: center; }
        .qr-section img { width: 80px; height: 80px; }
        @media print {
            button { display: none; }
            body { padding: 10px; }
        }
    </style>
</head>
<body>
<div class="header">
    <div class="logo-section">
        <h1>🦷 Asia Dental Lab</h1>
        <p>Tracking System - Order Work Sheet</p>
    </div>
    <div>
        <div class="order-number">{{ $order->order_number }}</div>
        <div class="order-date">{{ $order->order_date->format('d M Y') }}</div>
        <div style="margin-top:4px">
            <span class="status-badge">{{ $order->status_label }}</span>
            @if($order->priority === 'urgent')
                <span class="status-badge" style="background:#fee2e2;color:#dc2626;margin-left:4px">URGENT</span>
            @endif
        </div>
    </div>
</div>

<div class="section-title">Informasi Klinik & Pasien</div>
<div class="info-grid">
    <div class="info-item"><label>Klinik</label><value>{{ $order->clinic->name }}</value></div>
    <div class="info-item"><label>Dokter</label><value>{{ $order->doctor->name }}</value></div>
    <div class="info-item"><label>Nama Pasien</label><value>{{ $order->patient_name }}</value></div>
    <div class="info-item"><label>Deadline</label><value>{{ $order->deadline->format('d M Y') }}</value></div>
</div>

<div class="section-title">Spesifikasi Model Gigi</div>
<div class="info-grid">
    <div class="info-item"><label>Jenis Model</label><value>{{ $order->product_type_label }}</value></div>
    <div class="info-item"><label>Shade / Warna</label><value>{{ $order->shade ?: '-' }}</value></div>
    <div class="info-item"><label>Jumlah</label><value>{{ $order->quantity }} unit</value></div>
    <div class="info-item"><label>Posisi Gigi</label><value>{{ $order->teeth_positions ?: '-' }}</value></div>
</div>

<div class="section-title">Catatan Khusus</div>
<div class="notes-box">{{ $order->special_notes ?: 'Tidak ada catatan khusus.' }}</div>

<div class="footer">
    <div>
        <div style="font-size:11px;color:#64748b;margin-bottom:4px">Diterima Oleh:</div>
        <div class="signature-box"></div>
        <div style="font-size:10px;color:#94a3b8;margin-top:4px">Tanda Tangan & Tanggal</div>
    </div>
    <div>
        <div style="font-size:11px;color:#64748b;margin-bottom:4px">Dikerjakan Oleh:</div>
        <div class="signature-box"></div>
        <div style="font-size:10px;color:#94a3b8;margin-top:4px">Tanda Tangan & Tanggal</div>
    </div>
    @if($order->qr_code)
    <div class="qr-section">
        <div style="font-size:11px;color:#64748b;margin-bottom:4px">QR Tracking:</div>
        <img src="{{ asset('storage/'.$order->qr_code) }}" alt="QR Code">
    </div>
    @endif
</div>

<div style="text-align:center;margin-top:16px">
    <button onclick="window.print()" style="background:#0D47A1;color:white;border:none;padding:8px 20px;border-radius:6px;cursor:pointer;font-size:13px">
        🖨️ Cetak
    </button>
</div>
</body>
</html>
