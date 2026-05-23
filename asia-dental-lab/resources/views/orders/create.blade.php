@extends('layouts.app')
@section('title', 'Buat Order Baru')
@section('page-title', 'Buat Order Baru')
@section('breadcrumb', 'Order / Buat Baru')

@push('styles')
<style>
.teeth-grid { display: grid; grid-template-columns: repeat(8, 1fr); gap: 4px; }
.tooth-btn { border: 1.5px solid var(--border-color); background: var(--card-bg); color: var(--text-secondary); border-radius: 6px; padding: 4px 2px; font-size: 11px; cursor: pointer; text-align: center; transition: all 0.15s; }
.tooth-btn:hover { border-color: var(--primary); color: var(--primary); }
.tooth-btn.selected { background: var(--primary); border-color: var(--primary); color: white; }
.form-section-title { font-size: 13px; font-weight: 700; color: var(--text-primary); text-transform: uppercase; letter-spacing: 0.05em; padding-bottom: 10px; border-bottom: 2px solid var(--primary); margin-bottom: 16px; }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-lg-8">
        <form method="POST" action="{{ route('orders.store') }}" enctype="multipart/form-data" id="orderForm">
            @csrf
            <!-- Klinik & Dokter -->
            <div class="card mb-3">
                <div class="card-body p-4">
                    <div class="form-section-title"><i class="fa-solid fa-hospital me-2 text-primary"></i>Informasi Klinik</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">Klinik <span class="text-danger">*</span></label>
                            <select name="clinic_id" class="form-select select2 @error('clinic_id') is-invalid @enderror" required id="clinicSelect">
                                <option value="">-- Pilih Klinik --</option>
                                @foreach($clinics as $clinic)
                                    <option value="{{ $clinic->id }}" {{ old('clinic_id') == $clinic->id ? 'selected' : '' }}>
                                        {{ $clinic->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('clinic_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">Dokter <span class="text-danger">*</span></label>
                            <select name="doctor_id" class="form-select select2 @error('doctor_id') is-invalid @enderror" required id="doctorSelect">
                                <option value="">-- Pilih Dokter --</option>
                                @foreach($doctors as $doctor)
                                    <option value="{{ $doctor->id }}" data-clinic="{{ $doctor->clinic_id }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                        {{ $doctor->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('doctor_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">Nama Pasien <span class="text-danger">*</span></label>
                            <input type="text" name="patient_name" class="form-control @error('patient_name') is-invalid @enderror"
                                value="{{ old('patient_name') }}" placeholder="Nama lengkap pasien" required>
                            @error('patient_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="font-size:13px">Tanggal Order <span class="text-danger">*</span></label>
                            <input type="date" name="order_date" class="form-control @error('order_date') is-invalid @enderror"
                                value="{{ old('order_date', date('Y-m-d')) }}" required>
                            @error('order_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="font-size:13px">Deadline <span class="text-danger">*</span></label>
                            <input type="date" name="deadline" class="form-control @error('deadline') is-invalid @enderror"
                                value="{{ old('deadline') }}" required>
                            @error('deadline') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Spesifikasi Model -->
            <div class="card mb-3">
                <div class="card-body p-4">
                    <div class="form-section-title"><i class="fa-solid fa-tooth me-2 text-primary"></i>Spesifikasi Model Gigi</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">Jenis Model <span class="text-danger">*</span></label>
                            <select name="product_type" class="form-select @error('product_type') is-invalid @enderror" required>
                                <option value="">-- Pilih Jenis --</option>
                                @foreach($productTypes as $val => $label)
                                    <option value="{{ $val }}" {{ old('product_type') == $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('product_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="font-size:13px">Shade / Warna</label>
                            <input type="text" name="shade" class="form-control"
                                value="{{ old('shade') }}" placeholder="Misal: A2, B3, C1">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="font-size:13px">Jumlah</label>
                            <input type="number" name="quantity" class="form-control"
                                value="{{ old('quantity', 1) }}" min="1" max="99">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:13px">Prioritas</label>
                            <div class="d-flex gap-2">
                                <div class="form-check flex-fill">
                                    <input class="form-check-input" type="radio" name="priority" id="priorityNormal" value="normal" {{ old('priority','normal') == 'normal' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="priorityNormal" style="font-size:13px">Normal</label>
                                </div>
                                <div class="form-check flex-fill">
                                    <input class="form-check-input" type="radio" name="priority" id="priorityUrgent" value="urgent" {{ old('priority') == 'urgent' ? 'checked' : '' }}>
                                    <label class="form-check-label text-danger fw-semibold" for="priorityUrgent" style="font-size:13px">URGENT</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:13px">Harga (Opsional)</label>
                            <div class="input-group">
                                <span class="input-group-text" style="font-size:13px">Rp</span>
                                <input type="number" name="price" class="form-control"
                                    value="{{ old('price') }}" placeholder="0" min="0">
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold" style="font-size:13px">Posisi Gigi</label>
                            <div class="p-3 rounded-2 mb-2" style="background:var(--body-bg)">
                                <div style="font-size:11px;color:var(--text-secondary);margin-bottom:8px;text-align:center">
                                    Klik gigi yang akan dikerjakan (Kanan Atas | Kiri Atas / Kanan Bawah | Kiri Bawah)
                                </div>
                                <!-- Upper teeth -->
                                <div class="teeth-grid mb-1" id="upperTeeth">
                                    @foreach([18,17,16,15,14,13,12,11,21,22,23,24,25,26,27,28] as $tooth)
                                        <button type="button" class="tooth-btn" data-tooth="{{ $tooth }}" onclick="toggleTooth(this)">{{ $tooth }}</button>
                                    @endforeach
                                </div>
                                <div style="text-align:center;font-size:10px;color:var(--text-secondary);margin:4px 0">─────── Rahang Atas ─────── | ─────── Rahang Bawah ───────</div>
                                <!-- Lower teeth -->
                                <div class="teeth-grid" id="lowerTeeth">
                                    @foreach([48,47,46,45,44,43,42,41,31,32,33,34,35,36,37,38] as $tooth)
                                        <button type="button" class="tooth-btn" data-tooth="{{ $tooth }}" onclick="toggleTooth(this)">{{ $tooth }}</button>
                                    @endforeach
                                </div>
                            </div>
                            <input type="hidden" name="teeth_positions" id="teethPositions" value="{{ old('teeth_positions') }}">
                            <div style="font-size:11px;color:var(--text-secondary)">Dipilih: <span id="selectedTeeth">-</span></div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold" style="font-size:13px">Catatan Khusus</label>
                            <textarea name="special_notes" class="form-control" rows="3"
                                placeholder="Instruksi khusus, spesifikasi tambahan...">{{ old('special_notes') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upload Foto -->
            <div class="card mb-3">
                <div class="card-body p-4">
                    <div class="form-section-title"><i class="fa-solid fa-images me-2 text-primary"></i>Upload Foto Model</div>
                    <input type="file" name="images[]" id="imageInput" class="form-control" multiple accept="image/*">
                    <div style="font-size:12px;color:var(--text-secondary);margin-top:6px">
                        Bisa upload beberapa foto sekaligus. Format: JPG, PNG, GIF. Maks 5MB per foto.
                    </div>
                    <div id="imagePreview" class="d-flex flex-wrap gap-2 mt-3"></div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Order
                </button>
                <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>

    <!-- Info Sidebar -->
    <div class="col-lg-4">
        <div class="card mb-3 sticky-top" style="top: 80px">
            <div class="card-header">
                <i class="fa-solid fa-circle-info text-primary"></i>
                <h6 class="card-header-title">Panduan Pengisian</h6>
            </div>
            <div class="card-body p-3">
                <div class="d-flex gap-2 mb-3">
                    <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width:24px;height:24px;background:#dbeafe;color:#1d4ed8;font-size:11px;font-weight:700">1</div>
                    <div>
                        <div style="font-size:13px;font-weight:600">Pilih Klinik & Dokter</div>
                        <div style="font-size:12px;color:var(--text-secondary)">Dokter akan otomatis difilter berdasarkan klinik yang dipilih</div>
                    </div>
                </div>
                <div class="d-flex gap-2 mb-3">
                    <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width:24px;height:24px;background:#dbeafe;color:#1d4ed8;font-size:11px;font-weight:700">2</div>
                    <div>
                        <div style="font-size:13px;font-weight:600">Isi Spesifikasi Model</div>
                        <div style="font-size:12px;color:var(--text-secondary)">Pilih jenis model, shade warna, dan tandai posisi gigi</div>
                    </div>
                </div>
                <div class="d-flex gap-2 mb-3">
                    <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width:24px;height:24px;background:#dbeafe;color:#1d4ed8;font-size:11px;font-weight:700">3</div>
                    <div>
                        <div style="font-size:13px;font-weight:600">Upload Foto (Opsional)</div>
                        <div style="font-size:12px;color:var(--text-secondary)">Foto model cetakan, referensi, atau instruksi visual</div>
                    </div>
                </div>
                <hr>
                <div style="font-size:12px;color:var(--text-secondary)">
                    <i class="fa-solid fa-lightbulb text-warning me-1"></i>
                    QR Code tracking akan otomatis digenerate setelah order disimpan.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Filter doctors by clinic
$('#clinicSelect').on('change', function() {
    const clinicId = $(this).val();
    $('#doctorSelect').empty().append('<option value="">-- Pilih Dokter --</option>');

    if (clinicId) {
        fetch(`/api/clinics/${clinicId}/doctors`)
            .then(r => r.json())
            .then(doctors => {
                doctors.forEach(d => {
                    $('#doctorSelect').append(`<option value="${d.id}">${d.name}</option>`);
                });
            });
    }
});

// Teeth selection
let selectedTeeth = [];
const existingTeeth = '{{ old('teeth_positions') }}';
if (existingTeeth) {
    selectedTeeth = existingTeeth.split(',').filter(t => t);
    selectedTeeth.forEach(tooth => {
        const btn = document.querySelector(`.tooth-btn[data-tooth="${tooth.trim()}"]`);
        if (btn) btn.classList.add('selected');
    });
    updateTeethInput();
}

function toggleTooth(btn) {
    const tooth = btn.dataset.tooth;
    if (btn.classList.contains('selected')) {
        btn.classList.remove('selected');
        selectedTeeth = selectedTeeth.filter(t => t != tooth);
    } else {
        btn.classList.add('selected');
        selectedTeeth.push(tooth);
    }
    updateTeethInput();
}

function updateTeethInput() {
    document.getElementById('teethPositions').value = selectedTeeth.join(',');
    document.getElementById('selectedTeeth').textContent = selectedTeeth.length ? selectedTeeth.sort((a,b) => a-b).join(', ') : '-';
}

// Image preview
document.getElementById('imageInput').addEventListener('change', function(e) {
    const preview = document.getElementById('imagePreview');
    preview.innerHTML = '';
    [...e.target.files].forEach(file => {
        const reader = new FileReader();
        reader.onload = (ev) => {
            preview.innerHTML += `<div style="position:relative">
                <img src="${ev.target.result}" style="width:80px;height:80px;object-fit:cover;border-radius:8px;border:1px solid var(--border-color)">
            </div>`;
        };
        reader.readAsDataURL(file);
    });
});
</script>
@endpush
