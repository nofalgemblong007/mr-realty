@extends('layouts.marketing')

@section('title', 'Daftar Properti - MR Realty')

@section('page_title', 'Daftar Properti')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-md-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Cari Properti 🏢</h3>
            <p class="text-secondary mb-0">Temukan properti yang tersedia untuk ditawarkan kepada calon tenant.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <span class="badge bg-white border border-secondary-subtle text-secondary px-3 py-2 rounded-pill">
                <i class="fas fa-building me-2"></i>{{ $properties->total() }} properti
            </span>
        </div>
    </div>

    <!-- Filter Section - Modern -->
    <div class="card border-0 shadow-sm rounded-4 mb-4" data-aos="fade-up">
        <div class="card-body p-4">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-bold text-secondary">Cari Properti</label>
                    <div class="input-group">
                        <span class="input-group-text border-0" style="background: var(--primary-50);"><i class="fas fa-search text-secondary"></i></span>
                        <input type="text" name="search" class="form-control border-0" style="background: var(--primary-50);" placeholder="Nama atau lokasi..." value="{{ $search }}">
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label small fw-bold text-secondary">Tipe Properti</label>
                    <select name="type" class="form-select border-0" style="background: var(--primary-50);">
                        <option value="">Semua Tipe</option>
                        @php
                        $types = ['rumah' => 'Rumah', 'apartemen' => 'Apartemen', 'ruko' => 'Ruko', 'kios' => 'Kios', 'office' => 'Office', 'gudang' => 'Gudang', 'tanah' => 'Tanah', 'villa' => 'Villa', 'condotel' => 'Condotel', 'commercial' => 'Commercial Space'];
                        @endphp
                        @foreach($types as $key => $val)
                        <option value="{{ $key }}" {{ $type == $key ? 'selected' : '' }}>{{ $val }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label small fw-bold text-secondary">Status</label>
                    <select name="status" class="form-select border-0" style="background: var(--primary-50);">
                        <option value="">Semua Status</option>
                        <option value="available" {{ $status == 'available' ? 'selected' : '' }}>Tersedia</option>
                        <option value="rented" {{ $status == 'rented' ? 'selected' : '' }}>Disewa</option>
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <button type="submit" class="btn w-100 rounded-3" style="background: linear-gradient(135deg, var(--primary-500), var(--primary-600)); color: white;">
                        <i class="fas fa-filter me-2"></i>Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Properties Grid - Modern Cards -->
    <div class="row g-4 mb-4">
        @forelse($properties as $property)
        <div class="col-12 col-md-6 col-lg-4 col-xl-3" data-aos="fade-up">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 card-lift">
                <div class="position-relative">
                    @php
                    $statusClass = ['available' => 'success', 'rented' => 'warning', 'maintenance' => 'info'][$property->status] ?? 'secondary';
                    $statusLabel = ['available' => 'Tersedia', 'rented' => 'Disewa', 'maintenance' => 'Maintenance'][$property->status] ?? $property->status;
                    @endphp
                    <span class="badge position-absolute top-0 start-0 m-3 z-1 rounded-pill px-3 py-2 shadow-sm" 
                          style="background: {{ $property->status == 'available' ? '#dcfce7' : ($property->status == 'rented' ? '#fef3c7' : '#dbeafe') }}; 
                                 color: {{ $property->status == 'available' ? '#166534' : ($property->status == 'rented' ? '#92400e' : '#1e40af') }};">
                        {{ $statusLabel }}
                    </span>
                    
                    <div class="property-image-wrapper" style="height: 180px; overflow: hidden;">
                        @if($property->primaryImage)
                            <img src="{{ $property->primaryImage->url }}" class="w-100 h-100 object-fit-cover transition-all" alt="{{ $property->name }}">
                        @else
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, var(--primary-50), var(--secondary-50));">
                                <i class="fas fa-building fa-3x text-secondary opacity-25"></i>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge rounded-pill px-2 py-1 small" style="background: var(--primary-50); color: var(--primary-700);">
                            {{ $property->type_label }}
                        </span>
                    </div>
                    <h5 class="fw-bold text-dark mb-1 text-truncate" style="font-size: 1rem;">{{ $property->name }}</h5>
                    <p class="text-secondary small mb-3 text-truncate"><i class="fas fa-location-dot me-1"></i> {{ $property->address }}</p>
                    
                    <div class="d-flex justify-content-between align-items-center mt-auto border-top pt-3">
                        <div>
                            <div class="fw-bold" style="font-size: 0.95rem; color: var(--primary-600);">{{ $property->formatted_price }}</div>
                            <div class="text-secondary small">/bulan</div>
                        </div>
                        <a href="{{ route('marketing.properties.show', $property->id) }}" class="btn btn-sm rounded-3 px-3" style="background: var(--secondary-500); color: white;">
                            <i class="fas fa-eye me-1"></i> Detail
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <div class="mb-4">
                <i class="fas fa-building fa-4x text-secondary opacity-25"></i>
            </div>
            <h5 class="text-secondary mb-2">Tidak ada properti ditemukan</h5>
            <p class="text-secondary">Coba ubah filter atau kata kunci pencarian Anda.</p>
        </div>
        @endforelse
    </div>

    @if($properties->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $properties->links() }}
    </div>
    @endif
</div>

<style>
    .property-image-wrapper img {
        transition: all 0.4s ease;
    }
    .card-lift:hover .property-image-wrapper img {
        transform: scale(1.08);
    }
    .object-fit-cover {
        object-fit: cover;
    }
    .transition-all {
        transition: all 0.4s;
    }
</style>
@endsection