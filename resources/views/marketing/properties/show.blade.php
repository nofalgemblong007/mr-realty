@extends('layouts.marketing')

@section('title', 'Detail Properti - MR Realty')

@section('page_title', 'Detail Properti')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('marketing.properties.index') }}" class="btn btn-light rounded-circle shadow-sm">
                <i class="fas fa-arrow-left text-primary"></i>
            </a>
            <div>
                <h3 class="fw-bold mb-0">{{ $property->name }}</h3>
                <p class="text-secondary mb-0"><i class="fas fa-location-dot me-1"></i> {{ $property->address }}</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-8">
            <!-- Gallery -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div id="propertyGallery" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner bg-dark" style="height: 420px;">
                        @forelse($property->images as $index => $image)
                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }} h-100">
                            <img src="{{ $image->url }}" class="d-block w-100 h-100" style="object-fit: contain;" alt="Property">
                        </div>
                        @empty
                        <div class="carousel-item active h-100 d-flex align-items-center justify-content-center bg-light">
                            <div class="text-center">
                                <i class="fas fa-building fa-4x text-secondary opacity-25 mb-3"></i>
                                <p class="text-secondary mb-0">Tidak ada gambar</p>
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
                    <div class="carousel-indicators position-absolute bottom-0">
                        @foreach($property->images as $index => $image)
                        <button type="button" data-bs-target="#propertyGallery" data-bs-slide-to="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }} rounded-circle" style="width: 10px; height: 10px;"></button>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>

            <!-- Details Card -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-header border-0 bg-transparent p-4">
                    <h5 class="fw-bold mb-0">Informasi Properti</h5>
                </div>
                <div class="card-body p-4 pt-0">
                    <div class="row g-3">
                        <div class="col-6 col-md-4">
                            <div class="bg-light rounded-4 p-3 h-100">
                                <small class="text-secondary d-block mb-1">Tipe Properti</small>
                                <div class="fw-bold">{{ $property->type_label }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4">
                            <div class="bg-light rounded-4 p-3 h-100">
                                <small class="text-secondary d-block mb-1">Harga Sewa</small>
                                <div class="fw-bold text-primary" style="font-size: 1.1rem;">{{ $property->formatted_price }}<span class="text-secondary fw-normal">/bulan</span></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4">
                            <div class="bg-light rounded-4 p-3 h-100">
                                <small class="text-secondary d-block mb-1">Status</small>
                                <span class="badge bg-{{ $property->status === 'available' ? 'success' : 'warning' }} bg-opacity-10 text-{{ $property->status === 'available' ? 'success' : 'warning' }} rounded-pill px-3 py-2">
                                    {{ $property->status === 'available' ? 'Tersedia' : 'Disewa' }}
                                </span>
                            </div>
                        </div>
                        <div class="col-6 col-md-4">
                            <div class="bg-light rounded-4 p-3 h-100">
                                <small class="text-secondary d-block mb-1">Luas Bangunan</small>
                                <div class="fw-bold">{{ $property->size ?? '-' }} m²</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4">
                            <div class="bg-light rounded-4 p-3 h-100">
                                <small class="text-secondary d-block mb-1">Kamar Tidur</small>
                                <div class="fw-bold">{{ $property->bedroom ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4">
                            <div class="bg-light rounded-4 p-3 h-100">
                                <small class="text-secondary d-block mb-1">Kamar Mandi</small>
                                <div class="fw-bold">{{ $property->bathroom ?? '-' }}</div>
                            </div>
                        </div>
                    </div>
                    
                    @if($property->description)
                    <div class="mt-4">
                        <small class="text-secondary d-block mb-2">Deskripsi</small>
                        <p class="text-dark mb-0">{{ $property->description }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <!-- Action Card -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4" style="border-top: 4px solid #059669;">
                <div class="card-body p-4">
                    @if($property->status === 'available')
                    <div class="text-center mb-4">
                        <div class="icon-shape bg-success bg-opacity-10 text-success rounded-circle p-4 mb-3 mx-auto" style="width: 80px; height: 80px;">
                            <i class="fas fa-check fa-2x"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Properti Tersedia!</h5>
                        <p class="text-secondary small mb-0">Properti ini siap ditawarkan kepada calon tenant.</p>
                    </div>
                    <button class="btn btn-primary w-100 rounded-pill py-3 shadow-primary" onclick="copyToClipboard('{{ url()->current() }}')">
                        <i class="fas fa-share-nodes me-2"></i> Bagikan Link Properti
                    </button>
                    @else
                    <div class="text-center mb-4">
                        <div class="icon-shape bg-warning bg-opacity-10 text-warning rounded-circle p-4 mb-3 mx-auto" style="width: 80px; height: 80px;">
                            <i class="fas fa-home fa-2x"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Sedang Terisi</h5>
                        <p class="text-secondary small">Properti ini sedang disewa.</p>
                    </div>
                    <div class="bg-light rounded-4 p-3 mb-3">
                        <small class="text-secondary d-block mb-1">Penyewa Saat Ini</small>
                        <div class="fw-bold">{{ $property->activeContract->tenant->name ?? 'N/A' }}</div>
                        <small class="text-secondary">Kontrak berakhir: {{ $property->activeContract->end_date ? \Carbon\Carbon::parse($property->activeContract->end_date)->format('d M Y') : 'N/A' }}</small>
                    </div>
                    @if($property->activeContract && $property->activeContract->tenant->marketing_id === auth()->id())
                    <a href="{{ $property->activeContract->tenant->whatsapp_url }}" target="_blank" class="btn btn-success w-100 rounded-pill py-3">
                        <i class="fab fa-whatsapp me-2"></i> Hubungi Tenant
                    </a>
                    @endif
                    @endif
                </div>
            </div>

            <!-- Quick Info -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header border-0 bg-transparent p-4">
                    <h5 class="fw-bold mb-0">Informasi Tambahan</h5>
                </div>
                <div class="card-body p-4 pt-0">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-shape bg-primary bg-opacity-10 text-primary rounded-3 me-3" style="width: 40px; height: 40px;">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <small class="text-secondary d-block">Lokasi</small>
                            <div class="fw-medium">{{ $property->address }}</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="icon-shape bg-primary bg-opacity-10 text-primary rounded-3 me-3" style="width: 40px; height: 40px;">
                            <i class="fas fa-ruler-combined"></i>
                        </div>
                        <div>
                            <small class="text-secondary d-block">Luas</small>
                            <div class="fw-medium">{{ $property->size ?? '-' }} m²</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            alert('Link berhasil disalin ke clipboard!');
        });
    }
</script>

<style>
    .shadow-primary { box-shadow: 0 10px 20px -5px rgba(5, 150, 105, 0.4); }
    .icon-shape { display: flex; align-items: center; justify-content: center; }
</style>
@endsection