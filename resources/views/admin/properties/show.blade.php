@extends('layouts.admin')

@section('title', 'Detail Properti - MR Realty')

@section('page_title', 'Detail Properti')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('admin.properties.index') }}" class="btn btn-light rounded-circle shadow-sm">
                <i class="fas fa-arrow-left text-primary"></i>
            </a>
            <div>
                <h3 class="fw-bold mb-0">{{ $property->name }}</h3>
                <p class="text-secondary mb-0"><i class="fas fa-location-dot me-1"></i> {{ $property->address }}</p>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.properties.edit', $property->id) }}" class="btn btn-warning shadow-sm rounded-pill px-4">
                <i class="fas fa-edit me-2 small"></i> Edit Properti
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Main Content -->
        <div class="col-12 col-xl-8">
            <!-- Image Gallery -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4" data-aos="fade-up">
                <div id="propertyGallery" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        @foreach($property->images as $index => $image)
                        <button type="button" data-bs-target="#propertyGallery" data-bs-slide-to="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }}"></button>
                        @endforeach
                    </div>
                    <div class="carousel-inner bg-dark" style="height: 450px;">
                        @forelse($property->images as $index => $image)
                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }} h-100">
                            <img src="{{ $image->url }}" class="d-block w-100 h-100" style="object-fit: contain;" alt="Property Image">
                        </div>
                        @empty
                        <div class="carousel-item active h-100 d-flex align-items-center justify-content-center bg-light">
                            <div class="text-center text-secondary">
                                <i class="fas fa-image fa-4x mb-3 opacity-25"></i>
                                <p>Belum ada foto untuk properti ini.</p>
                            </div>
                        </div>
                        @endforelse
                    </div>
                    @if($property->images->count() > 1)
                    <button class="carousel-control-prev" type="button" data-bs-target="#propertyGallery" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#propertyGallery" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                    @endif
                </div>
                <div class="card-body p-4 bg-white border-top">
                    <div class="row g-3">
                        @foreach($property->images as $image)
                        <div class="col-2">
                            <img src="{{ $image->url }}" class="img-fluid rounded-3 border shadow-sm cursor-pointer hover-opacity" style="height: 60px; width: 100%; object-fit: cover;" data-bs-target="#propertyGallery" data-bs-slide-to="{{ $loop->index }}">
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Description & Contracts -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card-body p-4 p-md-5">
                    <h5 class="fw-bold mb-4">Riwayat Kontrak Sewa</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 border-0 text-uppercase small fw-bold text-secondary">Penyewa</th>
                                    <th class="border-0 text-uppercase small fw-bold text-secondary">Periode</th>
                                    <th class="border-0 text-uppercase small fw-bold text-secondary">Status</th>
                                    <th class="pe-4 border-0 text-end text-uppercase small fw-bold text-secondary">Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($property->contracts as $contract)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark">{{ $contract->tenant->name }}</div>
                                        <div class="text-secondary small">{{ $contract->tenant->phone }}</div>
                                    </td>
                                    <td>
                                        <div class="small">{{ $contract->start_date }} - {{ $contract->end_date }}</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $contract->status == 'active' ? 'success' : 'secondary' }} rounded-pill px-3">
                                            {{ ucfirst($contract->status) }}
                                        </span>
                                    </td>
                                    <td class="pe-4 text-end">
                                        <a href="{{ route('admin.contracts.show', $contract->id) }}" class="btn btn-light btn-sm rounded-circle"><i class="fas fa-chevron-right text-primary"></i></a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-secondary">Belum ada riwayat kontrak.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="col-12 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4" data-aos="fade-left">
                <div class="card-body p-4 p-md-5">
                    <h5 class="fw-bold mb-4">Ringkasan Properti</h5>
                    
                    <div class="d-flex flex-column gap-4">
                        <div class="info-item">
                            <small class="text-secondary d-block mb-1">Status Ketersediaan</small>
                            @php
                            $statusClass = ['available' => 'success', 'rented' => 'warning', 'maintenance' => 'info'][$property->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $statusClass }} fs-6 rounded-pill px-3 py-2">
                                {{ ucfirst($property->status) }}
                            </span>
                        </div>

                        <div class="info-item">
                            <small class="text-secondary d-block mb-1">Tipe Properti</small>
                            <div class="h5 fw-bold mb-0">{{ $property->type_label }}</div>
                        </div>

                        <div class="info-item">
                            <small class="text-secondary d-block mb-1">Harga Sewa / Bulan</small>
                            <div class="h4 fw-bold text-primary mb-0">{{ $property->formatted_price }}</div>
                        </div>

                        <div class="info-item">
                            <small class="text-secondary d-block mb-1">Tenant Aktif</small>
                            @if($property->activeContract)
                            <div class="h6 fw-bold mb-1">{{ $property->activeContract->tenant->name }}</div>
                            <small class="text-secondary">Sampai {{ $property->activeContract->end_date }}</small>
                            @else
                            <div class="text-secondary italic">Tidak ada tenant aktif</div>
                            @endif
                        </div>
                    </div>

                    @if($property->status === 'available')
                    <a href="{{ route('admin.contracts.create', ['property_id' => $property->id]) }}" class="btn btn-primary w-100 rounded-pill mt-4 py-3 shadow-primary">
                        <i class="fas fa-file-signature me-2"></i> Buat Kontrak Baru
                    </a>
                    @endif
                </div>
            </div>

            <!-- Additional Stats or Actions -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden" data-aos="fade-left" data-aos-delay="100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-md bg-light text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">Performa Aset</h6>
                            <p class="text-secondary small mb-0">Masa sewa rata-rata 12 bulan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .shadow-primary { box-shadow: 0 10px 20px -5px rgba(30, 58, 138, 0.4); }
    .cursor-pointer { cursor: pointer; }
    .hover-opacity:hover { opacity: 0.8; }
    .carousel-indicators [data-bs-target] { width: 10px; height: 10px; border-radius: 50%; }
</style>
@endsection
