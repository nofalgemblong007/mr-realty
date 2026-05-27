@extends('layouts.admin')

@section('title', 'Tambah Kontrak - MR Realty')

@section('page_title', 'Tambah Kontrak')

@section('content')
<div class="container-fluid p-0">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
            <!-- Header -->
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="{{ route('admin.contracts.index') }}" class="btn btn-light rounded-circle shadow-sm">
                    <i class="fas fa-arrow-left text-primary"></i>
                </a>
                <div>
                    <h3 class="fw-bold mb-0">Buat Kontrak Sewa</h3>
                    <p class="text-secondary mb-0">Daftarkan kontrak sewa baru antara tenant dan properti.</p>
                </div>
            </div>

            <!-- Form Card -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden" data-aos="fade-up">
                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('admin.contracts.store') }}">
                        @csrf
                        
                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Pilih Tenant <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-user text-secondary"></i></span>
                                    <select name="tenant_id" class="form-select bg-light border-0 @error('tenant_id') is-invalid @enderror" required>
                                        <option value="">Pilih Tenant</option>
                                        @foreach($tenants as $tenant)
                                        <option value="{{ $tenant->id }}" {{ old('tenant_id') == $tenant->id ? 'selected' : '' }}>{{ $tenant->name }} ({{ $tenant->phone }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('tenant_id')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Pilih Properti <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-building text-secondary"></i></span>
                                    <select name="property_id" class="form-select bg-light border-0 @error('property_id') is-invalid @enderror" required>
                                        <option value="">Pilih Properti</option>
                                        @foreach($properties as $property)
                                        <option value="{{ $property->id }}" {{ old('property_id') == $property->id ? 'selected' : '' }}>{{ $property->name }} - {{ $property->formatted_price }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('property_id')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tanggal Mulai <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-calendar-day text-secondary"></i></span>
                                    <input type="date" name="start_date" class="form-control bg-light border-0 @error('start_date') is-invalid @enderror" value="{{ old('start_date') }}" required>
                                </div>
                                @error('start_date')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tanggal Berakhir <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-calendar-check text-secondary"></i></span>
                                    <input type="date" name="end_date" class="form-control bg-light border-0 @error('end_date') is-invalid @enderror" value="{{ old('end_date') }}" required>
                                </div>
                                @error('end_date')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row g-4 mb-4">
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Harga Sewa <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0 fw-bold text-primary">Rp</span>
                                    <input type="number" name="price" class="form-control bg-light border-0 @error('price') is-invalid @enderror" value="{{ old('price') }}" placeholder="0" required>
                                </div>
                                @error('price')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-5">
                            <label class="form-label fw-bold">Catatan Kontrak</label>
                            <textarea name="notes" class="form-control bg-light border-0" rows="4" placeholder="Tambahkan catatan khusus jika ada">{{ old('notes') }}</textarea>
                        </div>
                        
                        <div class="d-flex justify-content-end gap-3 border-top pt-4">
                            <a href="{{ route('admin.contracts.index') }}" class="btn btn-light rounded-pill px-4">Batal</a>
                            <button type="submit" class="btn btn-primary shadow-primary rounded-pill px-5">
                                <i class="fas fa-save me-2 small"></i> Simpan Kontrak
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
