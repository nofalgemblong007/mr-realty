@extends('layouts.admin')

@section('title', 'Edit Tenant - MR Realty')

@section('page_title', 'Edit Tenant')

@section('content')
<div class="container-fluid p-0">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
            <!-- Header -->
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="{{ route('admin.tenants.index') }}" class="btn btn-light rounded-circle shadow-sm">
                    <i class="fas fa-arrow-left text-primary"></i>
                </a>
                <div>
                    <h3 class="fw-bold mb-0">Edit Tenant</h3>
                    <p class="text-secondary mb-0">Perbarui informasi untuk tenant <strong>{{ $tenant->name }}</strong>.</p>
                </div>
            </div>

            <!-- Form Card -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden" data-aos="fade-up">
                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('admin.tenants.update', $tenant->id) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-user text-secondary"></i></span>
                                    <input type="text" name="name" class="form-control bg-light border-0 @error('name') is-invalid @enderror" value="{{ old('name', $tenant->name) }}" placeholder="Masukkan nama tenant" required>
                                </div>
                                @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-envelope text-secondary"></i></span>
                                    <input type="email" name="email" class="form-control bg-light border-0 @error('email') is-invalid @enderror" value="{{ old('email', $tenant->email) }}" placeholder="example@mail.com" required>
                                </div>
                                @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">No. WhatsApp <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fab fa-whatsapp text-secondary"></i></span>
                                    <input type="text" name="phone" class="form-control bg-light border-0 @error('phone') is-invalid @enderror" value="{{ old('phone', $tenant->phone) }}" placeholder="081234567890" required>
                                </div>
                                @error('phone')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">PIC Marketing <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-user-tie text-secondary"></i></span>
                                    <select name="marketing_id" class="form-select bg-light border-0 @error('marketing_id') is-invalid @enderror" required>
                                        <option value="">Pilih Marketing</option>
                                        @foreach($marketings as $marketing)
                                        <option value="{{ $marketing->id }}" {{ old('marketing_id', $tenant->marketing_id) == $marketing->id ? 'selected' : '' }}>{{ $marketing->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('marketing_id')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-5">
                            <label class="form-label fw-bold">Alamat Domisili</label>
                            <textarea name="address" class="form-control bg-light border-0" rows="4" placeholder="Masukkan alamat lengkap tenant">{{ old('address', $tenant->address) }}</textarea>
                        </div>
                        
                        <div class="d-flex justify-content-end gap-3 border-top pt-4">
                            <a href="{{ route('admin.tenants.index') }}" class="btn btn-light rounded-pill px-4">Batal</a>
                            <button type="submit" class="btn btn-primary shadow-primary rounded-pill px-5">
                                <i class="fas fa-save me-2 small"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .shadow-primary {
        box-shadow: 0 10px 20px -5px rgba(30, 58, 138, 0.4);
    }
    .form-control:focus, .form-select:focus {
        background-color: #fff !important;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1) !important;
        border: 1px solid var(--primary-light) !important;
    }
</style>
@endsection
