@extends('layouts.app')
@section('title', 'Edit Order '.$order->order_number)
@section('page-title', 'Edit Order')
@section('breadcrumb', 'Order / '.$order->order_number.' / Edit')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <form method="POST" action="{{ route('orders.update', $order) }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="card mb-3">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3" style="font-size:13px;text-transform:uppercase;color:var(--text-secondary)">
                        <i class="fa-solid fa-hospital me-2"></i>Informasi Klinik
                    </h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">Klinik <span class="text-danger">*</span></label>
                            <select name="clinic_id" class="form-select select2" required>
                                @foreach(\App\Models\Clinic::where('is_active',true)->orderBy('name')->get() as $clinic)
                                    <option value="{{ $clinic->id }}" {{ $order->clinic_id == $clinic->id ? 'selected':'' }}>{{ $clinic->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">Dokter <span class="text-danger">*</span></label>
                            <select name="doctor_id" class="form-select select2" required>
                                @foreach(\App\Models\Doctor::where('is_active',true)->orderBy('name')->get() as $doctor)
                                    <option value="{{ $doctor->id }}" {{ $order->doctor_id == $doctor->id ? 'selected':'' }}>{{ $doctor->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">Nama Pasien <span class="text-danger">*</span></label>
                            <input type="text" name="patient_name" class="form-control" value="{{ old('patient_name', $order->patient_name) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="font-size:13px">Tanggal Order</label>
                            <input type="date" name="order_date" class="form-control" value="{{ old('order_date', $order->order_date->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="font-size:13px">Deadline</label>
                            <input type="date" name="deadline" class="form-control" value="{{ old('deadline', $order->deadline->format('Y-m-d')) }}" required>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3" style="font-size:13px;text-transform:uppercase;color:var(--text-secondary)">
                        <i class="fa-solid fa-tooth me-2"></i>Spesifikasi
                    </h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">Jenis Model</label>
                            <select name="product_type" class="form-select" required>
                                @foreach(\App\Models\Order::$productTypeLabels as $val => $label)
                                    <option value="{{ $val }}" {{ $order->product_type == $val ? 'selected':'' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="font-size:13px">Shade</label>
                            <input type="text" name="shade" class="form-control" value="{{ old('shade', $order->shade) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="font-size:13px">Jumlah</label>
                            <input type="number" name="quantity" class="form-control" value="{{ old('quantity', $order->quantity) }}" min="1">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:13px">Prioritas</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="priority" value="normal" id="editNormal" {{ $order->priority == 'normal' ? 'checked':'' }}>
                                    <label class="form-check-label" for="editNormal" style="font-size:13px">Normal</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="priority" value="urgent" id="editUrgent" {{ $order->priority == 'urgent' ? 'checked':'' }}>
                                    <label class="form-check-label text-danger fw-semibold" for="editUrgent" style="font-size:13px">URGENT</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:13px">Harga</label>
                            <div class="input-group">
                                <span class="input-group-text" style="font-size:13px">Rp</span>
                                <input type="number" name="price" class="form-control" value="{{ old('price', $order->price) }}" min="0">
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="font-size:13px">Posisi Gigi</label>
                            <input type="text" name="teeth_positions" class="form-control" value="{{ old('teeth_positions', $order->teeth_positions) }}" placeholder="Misal: 11,12,13,21,22">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="font-size:13px">Catatan Khusus</label>
                            <textarea name="special_notes" class="form-control" rows="3">{{ old('special_notes', $order->special_notes) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3" style="font-size:13px;text-transform:uppercase;color:var(--text-secondary)">
                        <i class="fa-solid fa-images me-2"></i>Upload Foto Tambahan
                    </h6>
                    <input type="file" name="images[]" class="form-control" multiple accept="image/*">
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Perubahan
                </button>
                <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
