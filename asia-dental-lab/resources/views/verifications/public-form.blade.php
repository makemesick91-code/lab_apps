<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Penerimaan - {{ $order->order_number }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: linear-gradient(135deg, #f0f4f8, #e8f0fe); min-height: 100vh; padding: 20px; }
        .container { max-width: 580px; }
        .header { background: linear-gradient(135deg, #0D47A1, #1976D2); color: white; border-radius: 16px 16px 0 0; padding: 20px 24px; }
        .form-card { background: white; border-radius: 0 0 16px 16px; padding: 24px; box-shadow: 0 8px 30px rgba(0,0,0,0.1); }
        .form-label { font-size: 13px; font-weight: 600; color: #374151; }
        .form-control, .form-select { border-radius: 8px; font-size: 13px; }
        #signaturePad { border: 2px dashed #e2e8f0; border-radius: 10px; background: white; width: 100%; height: 120px; cursor: crosshair; touch-action: none; display: block; }
        .btn-verify { background: #059669; color: white; border: none; width: 100%; padding: 12px; border-radius: 10px; font-size: 15px; font-weight: 600; }
        .btn-verify:hover { background: #047857; }
    </style>
</head>
<body>
<div class="container mx-auto">
    <div class="header">
        <div style="font-size:13px;opacity:0.8">🦷 Asia Dental Lab</div>
        <h5 class="mt-1 mb-0 fw-bold">Konfirmasi Penerimaan</h5>
        <div style="font-size:13px;opacity:0.9">Order: {{ $order->order_number }} | {{ $order->patient_name }}</div>
    </div>
    <div class="form-card">
        @if($errors->any())
        <div class="alert alert-danger" style="font-size:13px">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('verifications.public.store', $order->order_number) }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Penerima <span class="text-danger">*</span></label>
                <input type="text" name="received_by" class="form-control" placeholder="Nama lengkap penerima" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Tanggal Diterima <span class="text-danger">*</span></label>
                <input type="date" name="received_date" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Kondisi Paket</label>
                <select name="condition" class="form-select">
                    <option value="good">Baik / Lengkap</option>
                    <option value="incomplete">Tidak Lengkap</option>
                    <option value="damaged">Rusak</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Catatan</label>
                <textarea name="notes" class="form-control" rows="2" placeholder="Catatan tambahan..."></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Foto Penerimaan (Opsional)</label>
                <input type="file" name="photo" class="form-control" accept="image/*">
            </div>
            <div class="mb-3">
                <label class="form-label">Tanda Tangan</label>
                <canvas id="signaturePad"></canvas>
                <input type="hidden" name="signature" id="signatureData">
                <button type="button" onclick="clearSig()" class="btn btn-sm btn-outline-secondary mt-2">
                    Hapus Tanda Tangan
                </button>
            </div>
            <button type="submit" class="btn-verify" onclick="captureSig()">
                ✓ Konfirmasi Penerimaan
            </button>
        </form>
    </div>
    <div class="text-center mt-3" style="font-size:11px;color:#94a3b8">
        &copy; {{ date('Y') }} Asia Dental Lab Tracking System
    </div>
</div>

<script>
const canvas = document.getElementById('signaturePad');
const ctx = canvas.getContext('2d');
let drawing = false, lastX = 0, lastY = 0;

function getPos(e) {
    const r = canvas.getBoundingClientRect();
    const sx = canvas.width / r.width, sy = canvas.height / r.height;
    if (e.touches) return { x: (e.touches[0].clientX - r.left) * sx, y: (e.touches[0].clientY - r.top) * sy };
    return { x: (e.clientX - r.left) * sx, y: (e.clientY - r.top) * sy };
}
canvas.addEventListener('mousedown', e => { drawing = true; const p = getPos(e); lastX = p.x; lastY = p.y; });
canvas.addEventListener('mousemove', e => {
    if (!drawing) return;
    const p = getPos(e);
    ctx.beginPath(); ctx.moveTo(lastX, lastY); ctx.lineTo(p.x, p.y);
    ctx.strokeStyle = '#0D47A1'; ctx.lineWidth = 2; ctx.lineCap = 'round'; ctx.stroke();
    lastX = p.x; lastY = p.y;
});
canvas.addEventListener('mouseup', () => drawing = false);
canvas.addEventListener('touchstart', e => { e.preventDefault(); drawing = true; const p = getPos(e); lastX = p.x; lastY = p.y; });
canvas.addEventListener('touchmove', e => {
    if (!drawing) return; e.preventDefault();
    const p = getPos(e);
    ctx.beginPath(); ctx.moveTo(lastX, lastY); ctx.lineTo(p.x, p.y);
    ctx.strokeStyle = '#0D47A1'; ctx.lineWidth = 2; ctx.lineCap = 'round'; ctx.stroke();
    lastX = p.x; lastY = p.y;
});
canvas.addEventListener('touchend', () => drawing = false);

function clearSig() { ctx.clearRect(0, 0, canvas.width, canvas.height); document.getElementById('signatureData').value = ''; }
function captureSig() {
    const blank = document.createElement('canvas');
    blank.width = canvas.width; blank.height = canvas.height;
    if (canvas.toDataURL() !== blank.toDataURL()) {
        document.getElementById('signatureData').value = canvas.toDataURL('image/png');
    }
}
</script>
</body>
</html>
