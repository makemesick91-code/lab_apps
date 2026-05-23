<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Order - Asia Dental Lab</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f0f4f8; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card { border-radius: 16px; max-width: 440px; width: 100%; box-shadow: 0 8px 30px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
<div class="card text-center p-4">
    @if($order->status === 'sudah_diterima')
        <div style="font-size:48px;margin-bottom:16px">✅</div>
        <h5 class="fw-bold text-success">Sudah Diterima</h5>
        <p class="text-muted" style="font-size:13px">Order {{ $order->order_number }} sudah diverifikasi penerimaan.</p>
    @else
        <div style="font-size:48px;margin-bottom:16px">📦</div>
        <h5 class="fw-bold">Status: {{ $order->status_label }}</h5>
        <p class="text-muted" style="font-size:13px">Order ini belum dalam status sudah dikirim. Verifikasi belum dapat dilakukan.</p>
    @endif
    <a href="{{ route('tracking.public', $order->order_number) }}" class="btn btn-primary mt-3">
        Lihat Tracking Lengkap
    </a>
</div>
</body>
</html>
