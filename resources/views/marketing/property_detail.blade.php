@extends('layouts.marketing')

@section('title', 'Detail Properti - MR Realty')

@section('page_title', 'Detail Properti')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ url('/marketing/dashboard') }}" class="btn btn-light rounded-circle shadow-sm">
                <i class="fas fa-arrow-left text-primary"></i>
            </a>
            <div>
                <h3 class="fw-bold mb-0">{{ $property->property_name }}</h3>
                <p class="text-secondary mb-0 small">{{ $property->location ?? '-' }}</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-4">
            <!-- Info Card -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="border-top: 4px solid #059669;">
                <div class="card-header border-0 bg-transparent p-4">
                    <h5 class="fw-bold mb-0">Informasi Properti</h5>
                </div>
                <div class="card-body p-4 pt-0">
                    <div class="bg-light rounded-4 p-3 mb-3">
                        <small class="text-secondary d-block mb-1">Nama Properti</small>
                        <div class="fw-bold">{{ $property->property_name }}</div>
                    </div>
                    <div class="bg-light rounded-4 p-3 mb-3">
                        <small class="text-secondary d-block mb-1">Lokasi</small>
                        <div class="fw-medium">{{ $property->location ?? '-' }}</div>
                    </div>
                    <div class="bg-light rounded-4 p-3 mb-3">
                        <small class="text-secondary d-block mb-1">Lantai</small>
                        <div class="fw-medium">{{ $property->floor ?? '-' }}</div>
                    </div>
                    <div class="bg-light rounded-4 p-3 mb-3">
                        <small class="text-secondary d-block mb-1">Nomor Unit</small>
                        <div class="fw-medium">{{ $property->unit_number ?? '-' }}</div>
                    </div>
                    <div class="bg-light rounded-4 p-3">
                        <small class="text-secondary d-block mb-1">Harga Sewa</small>
                        <div class="fw-bold text-primary" style="font-size: 1.1rem;">Rp {{ number_format($property->rental_price, 0, ',', '.') }}<span class="text-secondary fw-normal">/bulan</span></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-8">
            <!-- Description -->
            @if($property->description)
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-header border-0 bg-transparent p-4">
                    <h5 class="fw-bold mb-0">Deskripsi</h5>
                </div>
                <div class="card-body p-4 pt-0">
                    <p class="text-dark mb-0">{{ $property->description }}</p>
                </div>
            </div>
            @endif

            <!-- Current Tenant -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header border-0 bg-transparent p-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Kontrak Saat Ini</h5>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">{{ $property->leaseContracts->count() }} kontrak</span>
                </div>
                <div class="card-body p-0">
                    @if($property->leaseContracts->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 border-0 text-uppercase small fw-bold text-secondary">Tenant</th>
                                    <th class="border-0 text-uppercase small fw-bold text-secondary">Mulai</th>
                                    <th class="border-0 text-uppercase small fw-bold text-secondary">Berakhir</th>
                                    <th class="border-0 text-uppercase small fw-bold text-secondary">Harga</th>
                                    <th class="pe-4 border-0 text-uppercase small fw-bold text-secondary">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($property->leaseContracts as $contract)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-medium text-dark">{{ $contract->tenant->tenant_name ?? 'N/A' }}</div>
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
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <div class="mb-3">
                            <i class="fas fa-home fa-3x text-secondary opacity-25"></i>
                        </div>
                        <h6 class="text-secondary mb-1">Belum ada kontrak</h6>
                        <p class="text-secondary small mb-0">Properti ini belum memiliki kontrak.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection