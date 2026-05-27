@extends('layouts.marketing')

@section('title', 'Kontrak Mendesak - MR Realty')

@section('page_title', 'Kontrak Mendesak (< 7 hari)')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-md-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Kontrak Mendesak 🚨</h3>
            <p class="text-secondary mb-0">Kontrak yang akan berakhir dalam 7 hari ke depan.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2">
                <i class="fas fa-triangle-exclamation me-2"></i>{{ $contracts->count() }} kontrak
            </span>
        </div>
    </div>

    <!-- Alert Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4" style="border-left: 4px solid #ef4444;">
        <div class="card-body p-4">
            <div class="d-flex align-items-center">
                <div class="icon-shape bg-danger bg-opacity-10 text-danger rounded-circle p-3 me-3" style="width: 60px; height: 60px;">
                    <i class="fas fa-bell fa-xl"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Perlu Tindakan Segera!</h5>
                    <p class="text-secondary mb-0 small">Kontrak berikut akan berakhir dalam waktu dekat. Segera hubungi tenant!</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden" data-aos="fade-up">
        <div class="card-header border-0 bg-transparent p-4 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0">Daftar Kontrak Mendesak</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 border-0 text-uppercase small fw-bold text-secondary">Tenant</th>
                            <th class="border-0 text-uppercase small fw-bold text-secondary">Properti</th>
                            <th class="border-0 text-uppercase small fw-bold text-secondary">Tanggal Berakhir</th>
                            <th class="border-0 text-uppercase small fw-bold text-secondary">Sisa Hari</th>
                            <th class="pe-4 border-0 text-uppercase small fw-bold text-secondary text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($contracts as $contract)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $contract->tenant->tenant_name }}</div>
                                <div class="text-secondary small">{{ $contract->tenant->phone }}</div>
                            </td>
                            <td>
                                <div class="text-dark">{{ $contract->property->property_name }}</div>
                            </td>
                            <td>
                                <div class="text-dark">{{ $contract->end_date->format('d M Y') }}</div>
                            </td>
                            <td>
                                <span class="badge bg-danger rounded-pill px-3">
                                    {{ $contract->remaining_days }} hari
                                </span>
                            </td>
                            <td class="pe-4 text-end">
                                <button type="button" class="btn btn-success btn-sm rounded-pill px-3" 
                                        onclick="sendWhatsApp('{{ $contract->tenant->phone }}', '{{ $contract->tenant->tenant_name }}')">
                                    <i class="fab fa-whatsapp me-1"></i> Hubungi
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="mb-3">
                                    <i class="fas fa-check-circle fa-3x text-success opacity-25"></i>
                                </div>
                                <h6 class="text-secondary mb-1">Tidak ada kontrak mendesak</h6>
                                <p class="text-secondary small mb-0">Semua kontrak dalam kondisi aman.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .icon-shape { display: flex; align-items: center; justify-content: center; }
</style>

@section('scripts')
<script>
function sendWhatsApp(phone, name) {
    phone = phone.replace(/[^0-9]/g, '');
    if (phone.startsWith('0')) {
        phone = '62' + phone.substring(1);
    }
    const message = encodeURIComponent('Halo ' + name + ', kontrak sewa Anda akan segera berakhir dalam {{ $contract->remaining_days }} hari. Silakan hubungi kami untuk perpanjangan.');
    window.open('https://wa.me/' + phone + '?text=' + message, '_blank');
}
</script>
@endsection