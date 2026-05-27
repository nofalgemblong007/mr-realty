@extends('layouts.marketing')

@section('title', 'Detail Tenant - MR Realty')

@section('page_title', 'Detail Tenant')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ url('/marketing/dashboard') }}" class="btn btn-light rounded-circle shadow-sm">
                <i class="fas fa-arrow-left text-primary"></i>
            </a>
            <div>
                <h3 class="fw-bold mb-0">{{ $tenant->tenant_name }}</h3>
                <p class="text-secondary mb-0 small">Detail informasi tenant</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-4">
            <!-- Profile Card -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="border-top: 4px solid #059669;">
                <div class="card-body p-4 text-center">
                    <div class="icon-shape bg-primary bg-opacity-10 text-primary rounded-circle p-4 mx-auto mb-3" style="width: 100px; height: 100px;">
                        <i class="fas fa-user fa-2x"></i>
                    </div>
                    <h4 class="fw-bold mb-1">{{ $tenant->tenant_name }}</h4>
                    <p class="text-secondary mb-3">{{ $tenant->company_name ?? '-' }}</p>
                    
                    <div class="d-flex justify-content-center gap-2 mb-4">
                        <a href="mailto:{{ $tenant->email }}" class="btn btn-light rounded-circle">
                            <i class="fas fa-envelope text-primary"></i>
                        </a>
                        <button type="button" class="btn btn-success rounded-circle" 
                                onclick="sendWhatsApp('{{ $tenant->phone }}', '{{ addslashes($tenant->tenant_name) }}')">
                            <i class="fab fa-whatsapp"></i>
                        </button>
                    </div>

                    <div class="text-start">
                        <div class="bg-light rounded-4 p-3 mb-3">
                            <small class="text-secondary d-block mb-1">Email</small>
                            <div class="fw-medium">{{ $tenant->email }}</div>
                        </div>
                        <div class="bg-light rounded-4 p-3 mb-3">
                            <small class="text-secondary d-block mb-1">No. HP</small>
                            <div class="fw-medium">{{ $tenant->phone }}</div>
                        </div>
                        @if($tenant->address)
                        <div class="bg-light rounded-4 p-3">
                            <small class="text-secondary d-block mb-1">Alamat</small>
                            <div class="fw-medium">{{ $tenant->address }}</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-8">
            <!-- Contracts -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header border-0 bg-transparent p-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Riwayat Kontrak</h5>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">{{ $tenant->leaseContracts->count() }} kontrak</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 border-0 text-uppercase small fw-bold text-secondary">Properti</th>
                                    <th class="border-0 text-uppercase small fw-bold text-secondary">Mulai</th>
                                    <th class="border-0 text-uppercase small fw-bold text-secondary">Berakhir</th>
                                    <th class="border-0 text-uppercase small fw-bold text-secondary">Harga</th>
                                    <th class="pe-4 border-0 text-uppercase small fw-bold text-secondary">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tenant->leaseContracts as $contract)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-medium text-dark">{{ $contract->property->property_name ?? 'N/A' }}</div>
                                    </td>
                                    <td>
                                        <div class="text-dark">{{ $contract->start_date->format('d M Y') }}</div>
                                    </td>
                                    <td>
                                        <div class="text-dark">{{ $contract->end_date->format('d M Y') }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-primary">Rp {{ number_format($contract->lease_price, 0, ',', '.') }}</div>
                                    </td>
                                    <td class="pe-4">
                                        <span class="badge bg-{{ $contract->status_color }} bg-opacity-10 text-{{ $contract->status_color }} rounded-pill px-3">
                                            {{ $contract->status_label }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="mb-3">
                                            <i class="fas fa-file-contract fa-3x text-secondary opacity-25"></i>
                                        </div>
                                        <h6 class="text-secondary mb-1">Belum ada kontrak</h6>
                                        <p class="text-secondary small mb-0">Tenant ini belum memiliki kontrak.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Notes -->
            @if($tenant->notes)
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mt-4">
                <div class="card-header border-0 bg-transparent p-4">
                    <h5 class="fw-bold mb-0">Catatan</h5>
                </div>
                <div class="card-body p-4 pt-0">
                    <p class="text-dark mb-0">{{ $tenant->notes }}</p>
                </div>
            </div>
            @endif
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
    const message = encodeURIComponent('Halo ' + name + ', ini adalah pengingat dari MR Realty.');
    window.open('https://wa.me/' + phone + '?text=' + message, '_blank');
}
</script>
@endsection