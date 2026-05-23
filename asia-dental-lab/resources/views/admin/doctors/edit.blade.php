@extends('layouts.app')
@section('title', 'Edit Dokter')
@section('page-title', 'Edit Dokter')
@section('breadcrumb', 'Admin / Dokter / Edit')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">
                <i class="fa-solid fa-user-pen text-primary"></i>
                <h6 class="card-header-title">Edit: {{ $doctor->name }}</h6>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.doctors.update', $doctor) }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:13px">Kode Dokter <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                                value="{{ old('code', $doctor->code) }}" required>
                            @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold" style="font-size:13px">Nama Dokter <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control"
                                value="{{ old('name', $doctor->name) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="font-size:13px">Klinik <span class="text-danger">*</span></label>
                            <select name="clinic_id" class="form-select select2" required>
                                @foreach($clinics as $clinic)
                                    <option value="{{ $clinic->id }}" {{ $doctor->clinic_id==$clinic->id ? 'selected':'' }}>{{ $clinic->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">Spesialisasi</label>
                            <input type="text" name="specialization" class="form-control" value="{{ old('specialization', $doctor->specialization) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">No. HP</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $doctor->phone) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $doctor->email) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="font-size:13px">Catatan</label>
                            <textarea name="notes" class="form-control" rows="2">{{ old('notes', $doctor->notes) }}</textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1" {{ $doctor->is_active ? 'checked':'' }}>
                                <label class="form-check-label fw-semibold" for="isActive" style="font-size:13px">Dokter Aktif</label>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.doctors.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
