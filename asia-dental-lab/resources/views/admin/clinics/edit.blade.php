@extends('layouts.app')
@section('title', 'Edit Klinik')
@section('page-title', 'Edit Klinik')
@section('breadcrumb', 'Admin / Klinik / Edit')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="fa-solid fa-hospital text-primary"></i>
                <h6 class="card-header-title">Edit: {{ $clinic->name }}</h6>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.clinics.update', $clinic) }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:13px">Kode Klinik <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                                value="{{ old('code', $clinic->code) }}" required>
                            @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold" style="font-size:13px">Nama Klinik <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $clinic->name) }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="font-size:13px">Alamat</label>
                            <textarea name="address" class="form-control" rows="2">{{ old('address', $clinic->address) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">Kota</label>
                            <input type="text" name="city" class="form-control" value="{{ old('city', $clinic->city) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">Provinsi</label>
                            <input type="text" name="province" class="form-control" value="{{ old('province', $clinic->province) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">No. Telepon</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $clinic->phone) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $clinic->email) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">Contact Person</label>
                            <input type="text" name="contact_person" class="form-control" value="{{ old('contact_person', $clinic->contact_person) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px">HP Contact Person</label>
                            <input type="text" name="contact_phone" class="form-control" value="{{ old('contact_phone', $clinic->contact_phone) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="font-size:13px">Catatan</label>
                            <textarea name="notes" class="form-control" rows="2">{{ old('notes', $clinic->notes) }}</textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1" {{ $clinic->is_active ? 'checked':'' }}>
                                <label class="form-check-label fw-semibold" for="isActive" style="font-size:13px">Klinik Aktif</label>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.clinics.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
