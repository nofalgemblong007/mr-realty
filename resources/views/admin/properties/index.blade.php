@extends('layouts.admin')

@section('title', 'Kelola Property - MR Realty')

@section('page_title', 'Kelola Property')

@section('content')
<div class="container-fluid p-0">
    <!-- Header Section -->
    <div class="d-md-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Daftar Properti</h3>
            <p class="text-secondary mb-0">Kelola aset properti dan pantau ketersediaannya secara real-time.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="{{ route('admin.properties.create') }}" class="btn btn-primary shadow-primary rounded-pill px-4">
                <i class="fas fa-plus me-2 small"></i> Tambah Properti
            </a>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <form method="GET" class="row g-3">
                <div class="col-12 col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-search text-secondary"></i></span>
                        <input type="text" name="search" class="form-control bg-light border-0" placeholder="Cari nama atau alamat..." value="{{ $search }}">
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <select name="type" class="form-select bg-light border-0">
                        <option value="">Semua Tipe</option>
                        @php
                        $types = [
                            'rumah' => 'Rumah', 'apartemen' => 'Apartemen', 'ruko' => 'Ruko',
                            'kios' => 'Kios', 'office' => 'Office', 'gudang' => 'Gudang',
                            'tanah' => 'Tanah', 'villa' => 'Villa', 'condotel' => 'Condotel',
                            'commercial' => 'Commercial Space'
                        ];
                        @endphp
                        @foreach($types as $key => $val)
                        <option value="{{ $key }}" {{ $type == $key ? 'selected' : '' }}>{{ $val }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <select name="status" class="form-select bg-light border-0">
                        <option value="">Semua Status</option>
                        <option value="available" {{ $status == 'available' ? 'selected' : '' }}>Tersedia</option>
                        <option value="rented" {{ $status == 'rented' ? 'selected' : '' }}>Disewa</option>
                        <option value="maintenance" {{ $status == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <button type="submit" class="btn btn-primary w-100 rounded-pill">
                        Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Properties Grid -->
    <div class="row g-4 mb-4">
        @forelse($properties as $property)
        <div class="col-12 col-md-6 col-xl-4" data-aos="fade-up">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <div class="position-relative">
                    <div class="property-badge position-absolute top-0 start-0 m-3 z-1">
                        @php
                        $statusClass = [
                            'available' => 'success',
                            'rented' => 'warning',
                            'maintenance' => 'info'
                        ][$property->status] ?? 'secondary';
                        $statusLabel = [
                            'available' => 'Tersedia',
                            'rented' => 'Disewa',
                            'maintenance' => 'Maintenance'
                        ][$property->status] ?? $property->status;
                        @endphp
                        <span class="badge bg-{{ $statusClass }} rounded-pill px-3 py-2 shadow-sm">
                            {{ $statusLabel }}
                        </span>
                    </div>
                    <div class="property-image-wrapper" style="height: 200px; overflow: hidden;">
                        @if($property->primaryImage)
                            <img src="{{ $property->primaryImage->url }}" class="card-img-top w-100 h-100" alt="{{ $property->name }}" style="object-fit: cover; transition: transform 0.3s;">
                        @else
                            <div class="w-100 h-100 bg-light d-flex align-items-center justify-content-center">
                                <i class="fas fa-building fa-3x text-secondary opacity-25"></i>
                            </div>
                        @endif
                    </div>
                    <div class="position-absolute bottom-0 end-0 m-3">
                        <span class="badge bg-white text-dark rounded-pill px-3 py-2 shadow-sm fw-bold">
                            {{ $types[$property->type] ?? $property->type }}
                        </span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark mb-2 text-truncate">{{ $property->name }}</h5>
                    <p class="text-secondary small mb-3"><i class="fas fa-location-dot me-1"></i> {{ Str::limit($property->address, 60) }}</p>
                    
                    <div class="d-flex justify-content-between align-items-center mt-auto">
                        <div>
                            <small class="text-secondary d-block">Harga Sewa</small>
                            <span class="fw-bold text-primary fs-5">{{ $property->formatted_price }}</span>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.properties.edit', $property->id) }}" class="btn btn-light btn-sm rounded-circle shadow-sm" title="Edit">
                                <i class="fas fa-edit text-warning"></i>
                            </a>
                            <a href="{{ route('admin.properties.show', $property->id) }}" class="btn btn-light btn-sm rounded-circle shadow-sm" title="Lihat Detail">
                                <i class="fas fa-arrow-right text-primary"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <img src="https://illustrations.popsy.co/blue/abstract-art-4.svg" alt="Empty" style="width: 200px;" class="mb-3 opacity-50">
            <h5 class="text-secondary">Tidak ada properti yang ditemukan.</h5>
            <p class="text-secondary small">Coba sesuaikan filter atau tambahkan properti baru.</p>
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
    .shadow-primary {
        box-shadow: 0 10px 20px -5px rgba(30, 58, 138, 0.4);
    }
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
    }
</style>
@endsection
