@extends('layouts.app')
@section('title', 'Verifikasi Penerimaan')
@section('page-title', 'Verifikasi Penerimaan')
@section('breadcrumb', 'Verifikasi / Form')

@push('styles')
<style>
#signaturePad { border: 2px dashed var(--border-color); border-radius: 10px; background: white; cursor: crosshair; touch-action: none; }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <!-- Order Info -->
        <div class="card mb-3" style="border-color:#1565C0">
            <div class="card-body p-3">
                <div class="d-flex gap-3 align-items-center">
                    <div class="stat-icon" style="background:#dbeafe;color:#1d4ed8;width:48px;height:48px;border-radius:10px;flex-shrink:0">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>
                    <div>
                        <div style="font-size:16px;font-weight:700;color:var(--primary)">{{ $order->order_number }}</div>
                        <div style="font-size:13px">Pasien: {{ $order->patient_name }}</div>
                        <div style="font-size:12px;color:var(--text-secondary)">
                            Klinik: {{ $order->clinic->name }} &bull; Dokter: {{ $order->doctor->name }}
                        </div>
                    </div>
                    @if($order->shipment)
                    <div class="ms-auto text-end">
                        <div style="font-size:12px;color:var(--text-secondary)">Kurir</div>
                        <div style="font-size:14px;font-weight:600">{{ $order->shipment->courier }}</div>
                        @if($order->shipment->tracking_number)
                            <div style="font-size:12px;color:var(--text-secondary)">{{ $order->shipment->tracking_number }}</div>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Verification Form -->
        <div class="card">
            <div class="card-header">
                <i class="fa-solid fa-circle-check text-success"></i>
                <h6 class="card-header-title">Form Verifikasi Penerimaan</h6>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('verifications.store', $order) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">Nama Penerima <span class="text-danger">*</span></label>
                            <input type="text" name="received_by" class="form-control @error('received_by') is-invalid @enderror"
                                value="{{ old('received_by') }}" placeholder="Nama lengkap penerima" required>
                            @error('received_by') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">Tanggal Diterima <span class="text-danger">*</span></label>
                            <input type="date" name="received_date" class="form-control @error('received_date') is-invalid @enderror"
                                value="{{ old('received_date', date('Y-m-d')) }}" required>
                            @error('received_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">Kondisi Paket <span class="text-danger">*</span></label>
                            <select name="condition" class="form-select" required>
                                <option value="good" {{ old('condition','good')=='good' ? 'selected':'' }}>Baik / Lengkap</option>
                                <option value="incomplete" {{ old('condition')=='incomplete' ? 'selected':'' }}>Tidak Lengkap</option>
                                <option value="damaged" {{ old('condition')=='damaged' ? 'selected':'' }}>Rusak</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="font-size:13px">Catatan Penerimaan</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Catatan tambahan...">{{ old('notes') }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">Foto Penerimaan</label>
                            <input type="file" name="photo" class="form-control" accept="image/*">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="font-size:13px">Tanda Tangan Digital</label>
                            <div class="mb-2">
                                <canvas id="signaturePad" width="500" height="150" style="width:100%;max-width:500px;display:block"></canvas>
                            </div>
                            <input type="hidden" name="signature" id="signatureData">
                            <div class="d-flex gap-2">
                                <button type="button" onclick="clearSignature()" class="btn btn-sm btn-outline-secondary">
                                    <i class="fa-solid fa-eraser me-1"></i> Hapus TTD
                                </button>
                                <span style="font-size:12px;color:var(--text-secondary);align-self:center">Tanda tangani di area abu-abu</span>
                            </div>
                        </div>
                    </div>
                    <hr class="my-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success" onclick="captureSignature()">
                            <i class="fa-solid fa-circle-check me-2"></i>Konfirmasi Penerimaan
                        </button>
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const canvas = document.getElementById('signaturePad');
const ctx = canvas.getContext('2d');
let isDrawing = false;
let lastX = 0, lastY = 0;

function getPos(e) {
    const rect = canvas.getBoundingClientRect();
    const scaleX = canvas.width / rect.width;
    const scaleY = canvas.height / rect.height;
    if (e.touches) {
        return { x: (e.touches[0].clientX - rect.left) * scaleX, y: (e.touches[0].clientY - rect.top) * scaleY };
    }
    return { x: (e.clientX - rect.left) * scaleX, y: (e.clientY - rect.top) * scaleY };
}

canvas.addEventListener('mousedown', (e) => { isDrawing = true; const p = getPos(e); lastX = p.x; lastY = p.y; });
canvas.addEventListener('mousemove', (e) => {
    if (!isDrawing) return;
    const p = getPos(e);
    ctx.beginPath();
    ctx.moveTo(lastX, lastY);
    ctx.lineTo(p.x, p.y);
    ctx.strokeStyle = '#0D47A1';
    ctx.lineWidth = 2;
    ctx.lineCap = 'round';
    ctx.stroke();
    lastX = p.x; lastY = p.y;
});
canvas.addEventListener('mouseup', () => isDrawing = false);
canvas.addEventListener('touchstart', (e) => { e.preventDefault(); isDrawing = true; const p = getPos(e); lastX = p.x; lastY = p.y; });
canvas.addEventListener('touchmove', (e) => {
    if (!isDrawing) return;
    e.preventDefault();
    const p = getPos(e);
    ctx.beginPath();
    ctx.moveTo(lastX, lastY);
    ctx.lineTo(p.x, p.y);
    ctx.strokeStyle = '#0D47A1';
    ctx.lineWidth = 2;
    ctx.lineCap = 'round';
    ctx.stroke();
    lastX = p.x; lastY = p.y;
});
canvas.addEventListener('touchend', () => isDrawing = false);

function clearSignature() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    document.getElementById('signatureData').value = '';
}

function captureSignature() {
    const blank = document.createElement('canvas');
    blank.width = canvas.width; blank.height = canvas.height;
    if (canvas.toDataURL() !== blank.toDataURL()) {
        document.getElementById('signatureData').value = canvas.toDataURL('image/png');
    }
}
</script>
@endpush
