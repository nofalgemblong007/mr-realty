@extends('layouts.admin')

@section('title', 'Detail Tenant - MR Realty')

@section('page_title', 'Detail Tenant')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('admin.tenants.index') }}" class="btn btn-light rounded-circle shadow-sm">
                <i class="fas fa-arrow-left text-primary"></i>
            </a>
            <div>
                <h3 class="fw-bold mb-0">{{ $tenant->name }}</h3>
                <p class="text-secondary mb-0"><i class="fas fa-envelope me-1"></i> {{ $tenant->email }}</p>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ $tenant->whatsapp_url }}" target="_blank" class="btn btn-success shadow-sm rounded-pill px-4">
                <i class="fab fa-whatsapp me-2"></i> Hubungi WhatsApp
            </a>
            <a href="{{ route('admin.tenants.edit', $tenant->id) }}" class="btn btn-warning shadow-sm rounded-pill px-4">
                <i class="fas fa-edit me-2 small"></i> Edit
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Sidebar Info -->
        <div class="col-12 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4" data-aos="fade-right">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="avatar-xl bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                            <i class="fas fa-user-circle fa-4x"></i>
                        </div>
                        <h5 class="fw-bold mb-1">{{ $tenant->name }}</h5>
                        <span class="badge bg-light text-primary rounded-pill px-3">Tenant Active</span>
                    </div>

                    <div class="d-flex flex-column gap-3">
                        <div class="p-3 bg-light rounded-4">
                            <small class="text-secondary d-block mb-1">Nomor Telepon</small>
                            <div class="fw-bold text-dark">{{ $tenant->phone }}</div>
                        </div>
                        <div class="p-3 bg-light rounded-4">
                            <small class="text-secondary d-block mb-1">PIC Marketing</small>
                            <div class="fw-bold text-dark">{{ $tenant->marketing->name ?? '-' }}</div>
                        </div>
                        <div class="p-3 bg-light rounded-4">
                            <small class="text-secondary d-block mb-1">Alamat Domisili</small>
                            <div class="fw-bold text-dark small">{{ $tenant->address ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-12 col-xl-8">
            <!-- Active Contract Summary -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-primary text-white" data-aos="fade-up">
                <div class="card-body p-4 p-md-5">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h5 class="fw-bold mb-2">Status Kontrak Saat Ini</h5>
                            @if($tenant->activeContract)
                                <p class="mb-0 opacity-75">Menyewa <strong>{{ $tenant->activeContract->property->name }}</strong> hingga {{ $tenant->activeContract->end_date->format('d M Y') }}</p>
                            @else
                                <p class="mb-0 opacity-75">Tenant ini belum memiliki kontrak aktif.</p>
                            @endif
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            @if($tenant->activeContract)
                                <a href="{{ route('admin.contracts.show', $tenant->activeContract->id) }}" class="btn btn-white rounded-pill px-4 text-primary fw-bold">Detail Kontrak</a>
                            @else
                                <a href="{{ route('admin.contracts.create', ['tenant_id' => $tenant->id]) }}" class="btn btn-white rounded-pill px-4 text-primary fw-bold">Buat Kontrak</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- History Table -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                <div class="card-header border-0 bg-transparent p-4">
                    <h5 class="fw-bold mb-0">Riwayat Seluruh Kontrak</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 border-0 text-uppercase small fw-bold text-secondary">Properti</th>
                                    <th class="border-0 text-uppercase small fw-bold text-secondary">Periode</th>
                                    <th class="border-0 text-uppercase small fw-bold text-secondary">Nilai Sewa</th>
                                    <th class="pe-4 border-0 text-center text-uppercase small fw-bold text-secondary">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tenant->contracts as $contract)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark">{{ $contract->property->name }}</div>
                                        <div class="text-secondary small">{{ $contract->property->type_label }}</div>
                                    </td>
                                    <td>
                                        <div class="small">{{ $contract->start_date->format('d/m/Y') }} - {{ $contract->end_date->format('d/m/Y') }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-primary">{{ $contract->formatted_price }}</div>
                                    </td>
                                    <td class="pe-4 text-center">
                                        @php
                                        $statusClass = ['active' => 'success', 'expired' => 'secondary', 'terminated' => 'danger'][$contract->status] ?? 'secondary';
                                        @endphp
                                        <span class="badge bg-{{ $statusClass }} bg-opacity-10 text-{{ $statusClass }} rounded-pill px-3">
                                            {{ ucfirst($contract->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-secondary">Belum ada riwayat kontrak.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .avatar-xl { display: flex; align-items: center; justify-content: center; background: var(--bg-body); }
</style>
@endsection
