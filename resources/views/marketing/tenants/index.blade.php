@extends('layouts.marketing')

@section('title', 'Tenant Saya - MR Realty')

@section('page_title', 'Tenant Saya')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-md-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Tenant Saya 👥</h3>
            <p class="text-secondary mb-0">Kelola dan pantau tenant yang Anda tangani.</p>
        </div>
    </div>

    <!-- Stats Cards - Modern -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden card-lift" data-aos="fade-up">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-4 p-3 me-3" style="background: var(--primary-50);">
                            <i class="fas fa-users fa-lg" style="color: var(--primary-600);"></i>
                        </div>
                        <div>
                            <h6 class="text-secondary mb-0">Total Tenant</h6>
                            <h4 class="fw-bold mb-0 counter" data-target="{{ $tenants->total() }}">{{ $tenants->total() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden card-lift" data-aos="fade-up" data-aos-delay="100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-4 p-3 me-3" style="background: var(--secondary-50);">
                            <i class="fas fa-file-circle-check fa-lg" style="color: var(--secondary-600);"></i>
                        </div>
                        <div>
                            <h6 class="text-secondary mb-0">Kontrak Aktif</h6>
                            <h4 class="fw-bold mb-0 counter" data-target="{{ $tenants->filter(fn($t) => $t->activeContract && $t->activeContract->status === 'active')->count() }}">{{ $tenants->filter(fn($t) => $t->activeContract && $t->activeContract->status === 'active')->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden card-lift" data-aos="fade-up" data-aos-delay="200">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-4 p-3 me-3" style="background: #fef3c7;">
                            <i class="fas fa-hourglass-half fa-lg" style="color: #d97706;"></i>
                        </div>
                        <div>
                            <h6 class="text-secondary mb-0">Segera Habis</h6>
                            <h4 class="fw-bold mb-0 counter" data-target="{{ $tenants->filter(fn($t) => $t->activeContract && $t->activeContract->status === 'expiring')->count() }}">{{ $tenants->filter(fn($t) => $t->activeContract && $t->activeContract->status === 'expiring')->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden card-lift" data-aos="fade-up" data-aos-delay="300">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-4 p-3 me-3" style="background: #fee2e2;">
                            <i class="fas fa-triangle-exclamation fa-lg" style="color: #dc2626;"></i>
                        </div>
                        <div>
                            <h6 class="text-secondary mb-0">Mendesak</h6>
                            <h4 class="fw-bold mb-0 counter" data-target="{{ $tenants->filter(fn($t) => $t->activeContract && $t->activeContract->status === 'urgent')->count() }}">{{ $tenants->filter(fn($t) => $t->activeContract && $t->activeContract->status === 'urgent')->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tenant Table - Modern -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden" data-aos="fade-up">
        <div class="card-header border-0 bg-transparent p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h5 class="fw-bold mb-0">Daftar Tenant</h5>
            <span class="badge rounded-pill px-3" style="background: var(--primary-50); color: var(--primary-700);">{{ $tenants->total() }} tenant</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Tenant</th>
                            <th>Kontak</th>
                            <th>Properti</th>
                            <th>Status</th>
                            <th>Sisa Hari</th>
                            <th class="pe-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tenants as $tenant)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: var(--primary-50);">
                                        <i class="fas fa-user" style="color: var(--primary-600);"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $tenant->name }}</div>
                                        <div class="text-secondary small">{{ $tenant->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="text-dark">{{ $tenant->phone }}</div>
                            </td>
                            <td>
                                @if($tenant->activeContract)
                                <div class="fw-medium text-dark">{{ $tenant->activeContract->property->name }}</div>
                                <div class="text-secondary small">{{ $tenant->activeContract->formatted_price }}</div>
                                @else
                                <span class="text-secondary">-</span>
                                @endif
                            </td>
                            <td>
                                @if($tenant->activeContract)
                                @php
                                $statusClass = [
                                    'active' => 'success',
                                    'expiring' => 'warning',
                                    'urgent' => 'danger',
                                    'expired' => 'secondary'
                                ][$tenant->activeContract->status] ?? 'secondary';
                                $statusLabel = [
                                    'active' => 'Aktif',
                                    'expiring' => 'Segera Habis',
                                    'urgent' => 'Mendesak',
                                    'expired' => 'Expired'
                                ][$tenant->activeContract->status] ?? $tenant->activeContract->status;
                                @endphp
                                <span class="status-badge {{ $tenant->activeContract->status }}">
                                    {{ $statusLabel }}
                                </span>
                                @else
                                <span class="text-secondary">-</span>
                                @endif
                            </td>
                            <td>
                                @if($tenant->activeContract)
                                <div class="fw-bold {{ $tenant->activeContract->remaining_days <= 30 ? 'text-danger' : 'text-dark' }}">
                                    {{ $tenant->activeContract->remaining_days < 0 ? 'Expired' : $tenant->activeContract->remaining_days . ' hari' }}
                                </div>
                                @else
                                <span class="text-secondary">-</span>
                                @endif
                            </td>
                            <td class="pe-4 text-end">
                                <a href="{{ $tenant->whatsapp_url }}" target="_blank" class="btn btn-sm rounded-pill px-3" style="background: #25d366; color: white;" title="Hubungi via WhatsApp">
                                    <i class="fab fa-whatsapp me-1"></i> Hubungi
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="mb-3">
                                    <i class="fas fa-users fa-3x text-secondary opacity-25"></i>
                                </div>
                                <h6 class="text-secondary mb-1">Belum ada tenant</h6>
                                <p class="text-secondary small mb-0">Tenant yang Anda tangani akan muncul di sini.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($tenants->hasPages())
        <div class="card-footer bg-white border-0 p-4">
            {{ $tenants->links() }}
        </div>
        @endif
    </div>
</div>

<style>
    .avatar-sm {
        width: 40px;
        height: 40px;
    }
</style>
@endsection