@extends('layouts.admin')

@section('title', 'Pengaturan - MR Realty')

@section('page_title', 'Pengaturan')

@section('content')
<div class="container-fluid p-0">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-8">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="icon-shape bg-primary bg-opacity-10 text-primary rounded-circle p-3">
                    <i class="fas fa-cog fa-xl"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0">Pengaturan Sistem</h3>
                    <p class="text-secondary mb-0">Kelola konfigurasi global aplikasi Anda.</p>
                </div>
            </div>

            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4" data-aos="fade-up">
                    <div class="card-header border-0 bg-transparent p-4">
                        <h5 class="fw-bold mb-0">Kontak & WhatsApp</h5>
                    </div>
                    <div class="card-body p-4 pt-0">
                        <div class="mb-4">
                            <label class="form-label fw-bold">Nomor WhatsApp Utama (Admin)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="fab fa-whatsapp text-success"></i></span>
                                <input type="text" name="admin_whatsapp" class="form-control bg-light border-0" value="{{ \App\Models\Setting::getValue('admin_whatsapp') }}" placeholder="Contoh: 081234567890">
                            </div>
                            <small class="text-secondary mt-1 d-block">Nomor ini akan digunakan sebagai tujuan utama chat dari website.</small>
                        </div>

                        <div class="mb-2">
                            <label class="form-label fw-bold">Pesan Otomatis (Default)</label>
                            <textarea name="admin_whatsapp_message" class="form-control bg-light border-0" rows="3" placeholder="Halo Admin, saya tertarik dengan properti di MR Realty.">{{ \App\Models\Setting::getValue('admin_whatsapp_message') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-header border-0 bg-transparent p-4">
                        <h5 class="fw-bold mb-0">Informasi Perusahaan</h5>
                    </div>
                    <div class="card-body p-4 pt-0">
                        <div class="mb-4">
                            <label class="form-label fw-bold">Nama Aplikasi/Perusahaan</label>
                            <input type="text" name="app_name" class="form-control bg-light border-0" value="{{ \App\Models\Setting::getValue('app_name', 'MR Realty') }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-bold">Alamat Kantor</label>
                            <textarea name="office_address" class="form-control bg-light border-0" rows="2">{{ \App\Models\Setting::getValue('office_address') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-primary shadow-primary rounded-pill px-5 py-3">
                        <i class="fas fa-save me-2"></i> Simpan Semua Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .shadow-primary { box-shadow: 0 10px 20px -5px rgba(30, 58, 138, 0.4); }
    .icon-shape { width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; }
</style>
@endsection
