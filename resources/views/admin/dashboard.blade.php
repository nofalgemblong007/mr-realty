@extends('layouts.admin')

@section('title', 'Dashboard Admin - MR Realty')

@section('page_title', 'Dashboard')

@section('content')
<div class="container-fluid p-0">
    <!-- Header Section -->
    <div class="d-md-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Selamat Datang, {{ auth()->user()->name }}! 👋</h3>
            <p class="text-secondary mb-0">Berikut adalah ringkasan performa properti Anda hari ini.</p>
        </div>
        <div class="mt-3 mt-md-0 d-flex gap-2">
            <a href="{{ route('admin.settings.index') }}" class="btn btn-white border shadow-sm rounded-pill px-4">
                <i class="fas fa-cog me-2 small"></i> Pengaturan
            </a>
            <button class="btn btn-white border shadow-sm rounded-pill px-4">
                <i class="fas fa-download me-2 small"></i> Export Report
            </button>
            <a href="{{ route('admin.contracts.create') }}" class="btn btn-primary shadow-primary rounded-pill px-4">
                <i class="fas fa-plus me-2 small"></i> Kontrak Baru
            </a>
        </div>
    </div>

    <!-- Statistics Grid -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm overflow-hidden" data-aos="fade-up">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="icon-shape bg-primary bg-opacity-10 text-primary rounded-4 p-3">
                            <i class="fas fa-building fa-xl"></i>
                        </div>
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                            <i class="fas fa-arrow-up me-1 small"></i> 12%
                        </span>
                    </div>
                    <h6 class="text-secondary fw-medium mb-1">Total Properti</h6>
                    <h2 class="fw-bold mb-0">{{ $stats['total_properties'] }}</h2>
                </div>
                <div class="progress rounded-0" style="height: 4px;">
                    <div class="progress-bar bg-primary" role="progressbar" style="width: 70%"></div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="icon-shape bg-success bg-opacity-10 text-success rounded-4 p-3">
                            <i class="fas fa-users fa-xl"></i>
                        </div>
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                            <i class="fas fa-arrow-up me-1 small"></i> 8%
                        </span>
                    </div>
                    <h6 class="text-secondary fw-medium mb-1">Total Tenant</h6>
                    <h2 class="fw-bold mb-0">{{ $stats['total_tenants'] }}</h2>
                </div>
                <div class="progress rounded-0" style="height: 4px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: 85%"></div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="icon-shape bg-info bg-opacity-10 text-info rounded-4 p-3">
                            <i class="fas fa-file-contract fa-xl"></i>
                        </div>
                        <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-2">
                            <i class="fas fa-clock me-1 small"></i> Aktif
                        </span>
                    </div>
                    <h6 class="text-secondary fw-medium mb-1">Kontrak Aktif</h6>
                    <h2 class="fw-bold mb-0">{{ $stats['active_contracts'] }}</h2>
                </div>
                <div class="progress rounded-0" style="height: 4px;">
                    <div class="progress-bar bg-info" role="progressbar" style="width: 60%"></div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm overflow-hidden" data-aos="fade-up" data-aos-delay="300">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="icon-shape bg-warning bg-opacity-10 text-warning rounded-4 p-3">
                            <i class="fas fa-user-tie fa-xl"></i>
                        </div>
                        <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3 py-2">
                            <i class="fas fa-check me-1 small"></i> Tim
                        </span>
                    </div>
                    <h6 class="text-secondary fw-medium mb-1">Total Marketing</h6>
                    <h2 class="fw-bold mb-0">{{ $stats['total_marketing'] }}</h2>
                </div>
                <div class="progress rounded-0" style="height: 4px;">
                    <div class="progress-bar bg-warning" role="progressbar" style="width: 100%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Main Table Section -->
        <div class="col-12 col-xl-8">
            <div class="card border-0 shadow-sm rounded-4 h-100" data-aos="fade-right">
                <div class="card-header border-0 bg-transparent p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-0">Kontrak Terbaru</h5>
                        <p class="text-secondary small mb-0">Daftar kontrak yang baru saja ditambahkan.</p>
                    </div>
                    <a href="{{ route('admin.contracts.index') }}" class="btn btn-light btn-sm rounded-pill px-3">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 border-0 text-uppercase small fw-bold text-secondary">Tenant</th>
                                    <th class="border-0 text-uppercase small fw-bold text-secondary">Properti</th>
                                    <th class="border-0 text-uppercase small fw-bold text-secondary">Status</th>
                                    <th class="border-0 text-uppercase small fw-bold text-secondary">Sisa Hari</th>
                                    <th class="pe-4 border-0 text-center text-uppercase small fw-bold text-secondary">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentContracts as $contract)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary bg-opacity-10 text-primary rounded-circle p-2 me-3 d-none d-sm-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-user small"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark">{{ $contract->tenant->name }}</div>
                                                <div class="text-secondary small">{{ $contract->tenant->phone }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-dark fw-medium">{{ $contract->property->name }}</div>
                                        <div class="text-secondary small">Exp: {{ $contract->formatted_end_date }}</div>
                                    </td>
                                    <td>
                                        @php
                                        $statusConfig = [
                                            'active' => ['class' => 'success', 'label' => 'Aktif'],
                                            'expiring' => ['class' => 'warning', 'label' => 'Segera Habis'],
                                            'urgent' => ['class' => 'orange', 'label' => 'Mendesak'],
                                            'expired' => ['class' => 'danger', 'label' => 'Expired']
                                        ][$contract->status] ?? ['class' => 'secondary', 'label' => $contract->status];
                                        @endphp
                                        <span class="badge bg-{{ $statusConfig['class'] }} bg-opacity-10 text-{{ $statusConfig['class'] }} rounded-pill px-3 py-2">
                                            <i class="fas fa-circle me-1 small"></i> {{ $statusConfig['label'] }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($contract->remaining_days < 0)
                                        <span class="text-danger fw-bold">Expired {{ abs($contract->remaining_days) }} hari</span>
                                        @elseif($contract->remaining_days == 0)
                                        <span class="text-danger fw-bold pulse-animation">Hari ini!</span>
                                        @else
                                        <div class="fw-bold">{{ $contract->remaining_days }} hari</div>
                                        <div class="progress mt-1" style="height: 4px; width: 60px;">
                                            <div class="progress-bar bg-{{ $contract->remaining_days <= 30 ? 'warning' : 'primary' }}" style="width: {{ min(100, ($contract->remaining_days / 365) * 100) }}%"></div>
                                        </div>
                                        @endif
                                    </td>
                                    <td class="pe-4 text-center">
                                        <a href="{{ route('admin.contracts.show', $contract->id) }}" class="btn btn-light btn-sm rounded-circle shadow-sm" title="Lihat">
                                            <i class="fas fa-arrow-right text-primary"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <img src="https://illustrations.popsy.co/blue/waiting-for-customer.svg" alt="Empty" style="width: 150px;" class="mb-3 opacity-50">
                                        <p class="text-secondary mb-0">Belum ada data kontrak tersedia.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Dashboard Section -->
        <div class="col-12 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 h-100" data-aos="fade-left">
                <div class="card-header border-0 bg-transparent p-4">
                    <h5 class="fw-bold mb-0">Perhatian Khusus</h5>
                    <p class="text-secondary small mb-0">Kontrak yang memerlukan tindakan segera.</p>
                </div>
                <div class="card-body p-4 pt-0">
                    <div class="alert bg-warning bg-opacity-10 border-0 text-warning rounded-4 mb-4">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Segera Berakhir</h6>
                                <p class="small mb-0">Ada {{ $expiringContracts->count() }} kontrak yang harus segera diperpanjang.</p>
                            </div>
                        </div>
                    </div>

                    <div class="list-group list-group-flush gap-3">
                        @foreach($expiringContracts->take(5) as $contract)
                        <a href="{{ route('admin.contracts.show', $contract->id) }}" class="list-group-item list-group-item-action border rounded-4 p-3 border-light transition-all">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-{{ $contract->status == 'urgent' ? 'danger' : 'warning' }} rounded-pill">
                                    {{ $contract->remaining_days }} Hari Lagi
                                </span>
                                <small class="text-secondary">{{ $contract->formatted_end_date }}</small>
                            </div>
                            <h6 class="fw-bold mb-1">{{ $contract->tenant->name }}</h6>
                            <p class="small text-secondary mb-0"><i class="fas fa-building me-1"></i> {{ $contract->property->name }}</p>
                        </a>
                        @endforeach
                    </div>

                    @if($expiringContracts->count() > 5)
                    <button class="btn btn-outline-primary w-100 rounded-pill mt-4">Tampilkan Semua</button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .shadow-primary {
        box-shadow: 0 10px 20px -5px rgba(30, 58, 138, 0.4);
    }
    
    .icon-shape {
        width: 54px;
        height: 54px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .transition-all {
        transition: all 0.3s ease;
    }

    .list-group-item:hover {
        transform: scale(1.02);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        border-color: var(--primary-light) !important;
    }

    .pulse-animation {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.05); opacity: 0.8; }
        100% { transform: scale(1); opacity: 1; }
    }

    .bg-orange { background-color: #f97316; }
    .text-orange { color: #f97316; }
</style>
@endsection
