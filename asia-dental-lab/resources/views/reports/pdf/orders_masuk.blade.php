<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Order Masuk</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #1a202c; margin: 0; padding: 15px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #1565C0; padding-bottom: 10px; }
        .header h1 { color: #1565C0; font-size: 16px; margin: 0 0 4px; }
        .header p { color: #64748b; font-size: 11px; margin: 0; }
        .meta { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #1565C0; color: white; padding: 6px 8px; text-align: left; font-size: 10px; }
        td { padding: 5px 8px; border-bottom: 1px solid #e2e8f0; font-size: 10px; }
        tr:nth-child(even) td { background: #f8fafc; }
        .badge { padding: 2px 6px; border-radius: 10px; font-size: 9px; font-weight: bold; }
        .badge-success { background: #d1fae5; color: #059669; }
        .badge-primary { background: #dbeafe; color: #1d4ed8; }
        .badge-warning { background: #fef3c7; color: #d97706; }
        .badge-danger { background: #fee2e2; color: #dc2626; }
        .footer { margin-top: 20px; text-align: right; color: #94a3b8; font-size: 10px; }
        .summary { margin-bottom: 15px; padding: 10px; background: #f8fafc; border-radius: 6px; }
        .summary span { margin-right: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>🦷 Asia Dental Lab Tracking System</h1>
        <p>Laporan Order Masuk &mdash; Periode {{ \Carbon\Carbon::parse($date_from)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($date_to)->format('d M Y') }}</p>
    </div>

    <div class="summary">
        <strong>Total Order:</strong> <span>{{ count($orders) }}</span>
        <span>| Dicetak: {{ now()->format('d M Y, H:i') }}</span>
    </div>

    <table>
        <thead>
            <tr>
                <th>No. Order</th>
                <th>Tgl Order</th>
                <th>Pasien</th>
                <th>Dokter</th>
                <th>Klinik</th>
                <th>Jenis</th>
                <th>Deadline</th>
                <th>Prioritas</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td><strong>{{ $order->order_number }}</strong></td>
                <td>{{ $order->order_date->format('d/m/Y') }}</td>
                <td>{{ $order->patient_name }}</td>
                <td>{{ $order->doctor->name }}</td>
                <td>{{ $order->clinic->name }}</td>
                <td>{{ $order->product_type_label }}</td>
                <td style="color:{{ $order->is_overdue ? '#dc2626':'' }}">{{ $order->deadline->format('d/m/Y') }}</td>
                <td>{{ strtoupper($order->priority) }}</td>
                <td>{{ $order->status_label }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Asia Dental Lab &mdash; Dicetak {{ now()->format('d M Y H:i') }}
    </div>
</body>
</html>
