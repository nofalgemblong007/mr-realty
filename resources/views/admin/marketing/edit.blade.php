@extends('layouts.admin')

@section('title', 'Edit Marketing - MR Realty')

@section('page_title', 'Edit Marketing')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('admin.marketing.index') }}" class="btn btn-light rounded-circle shadow-sm">
                <i class="fas fa-arrow-left text-primary"></i>
            </a>
            <div>
                <h3 class="fw-bold mb-0">Edit Marketing</h3>
                <p class="text-secondary mb-0 small">Perbarui informasi marketing.</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden" data-aos="fade-up">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.marketing.update', $marketing->id) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold">Nama <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control bg-light border-0" value="{{ $marketing->name }}" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control bg-light border-0" value="{{ $marketing->email }}" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold">No. HP</label>
                                <input type="text" name="phone" class="form-control bg-light border-0" value="{{ $marketing->phone }}">
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold">Password Baru</label>
                                <input type="password" name="password" class="form-control bg-light border-0" placeholder="Kosongkan jika tidak diubah">
                            </div>
                        </div>
                        
                        <div class="d-flex gap-3 mt-4">
                            <button type="submit" class="btn btn-primary rounded-pill px-4">
                                <i class="fas fa-save me-2"></i> Update
                            </button>
                            <a href="{{ route('admin.marketing.index') }}" class="btn btn-light rounded-pill px-4">
                                <i class="fas fa-arrow-left me-2"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection