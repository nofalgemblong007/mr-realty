@extends('layouts.admin')

@section('title', 'Edit Properti - MR Realty')

@section('page_title', 'Edit Properti')

@section('content')
<div class="container-fluid p-0">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
            <!-- Header -->
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="{{ route('admin.properties.index') }}" class="btn btn-light rounded-circle shadow-sm">
                    <i class="fas fa-arrow-left text-primary"></i>
                </a>
                <div>
                    <h3 class="fw-bold mb-0">Edit Properti</h3>
                    <p class="text-secondary mb-0">Perbarui detail properti <strong>{{ $property->name }}</strong>.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.properties.update', $property->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-4">
                    <!-- Left Column: Details -->
                    <div class="col-12 col-lg-7">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden" data-aos="fade-up">
                            <div class="card-body p-4 p-md-5">
                                <h5 class="fw-bold mb-4">Informasi Properti</h5>
                                <div class="row g-4 mb-4">
                                    <div class="col-md-12">
                                        <label class="form-label fw-bold">Nama Properti <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control bg-light border-0 @error('name') is-invalid @enderror" value="{{ old('name', $property->name) }}" required>
                                        @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Tipe Properti <span class="text-danger">*</span></label>
                                        <select name="type" class="form-select bg-light border-0 @error('type') is-invalid @enderror" required>
                                            @php
                                            $types = ['rumah' => 'Rumah', 'apartemen' => 'Apartemen', 'ruko' => 'Ruko', 'kios' => 'Kios', 'office' => 'Office', 'gudang' => 'Gudang', 'tanah' => 'Tanah', 'villa' => 'Villa', 'condotel' => 'Condotel', 'commercial' => 'Commercial Space'];
                                            @endphp
                                            @foreach($types as $key => $val)
                                            <option value="{{ $key }}" {{ old('type', $property->type) == $key ? 'selected' : '' }}>{{ $val }}</option>
                                            @endforeach
                                        </select>
                                        @error('type') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Harga Sewa <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-0 fw-bold">Rp</span>
                                            <input type="number" name="price" class="form-control bg-light border-0 @error('price') is-invalid @enderror" value="{{ old('price', $property->price) }}" required>
                                        </div>
                                        @error('price') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Alamat Lengkap <span class="text-danger">*</span></label>
                                    <textarea name="address" class="form-control bg-light border-0 @error('address') is-invalid @enderror" rows="4" required>{{ old('address', $property->address) }}</textarea>
                                    @error('address') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                                    <select name="status" class="form-select bg-light border-0 @error('status') is-invalid @enderror" required>
                                        <option value="available" {{ old('status', $property->status) == 'available' ? 'selected' : '' }}>Tersedia</option>
                                        <option value="rented" {{ old('status', $property->status) == 'rented' ? 'selected' : '' }}>Disewa</option>
                                        <option value="maintenance" {{ old('status', $property->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                    </select>
                                    @error('status') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Images -->
                    <div class="col-12 col-lg-5">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4" data-aos="fade-up" data-aos-delay="100">
                            <div class="card-body p-4 p-md-5">
                                <h5 class="fw-bold mb-4">Unggah Foto Baru</h5>
                                <div class="upload-zone border-2 border-dashed rounded-4 p-4 text-center bg-light" id="dropZone">
                                    <input type="file" name="images[]" id="imageInput" class="d-none" multiple accept="image/*">
                                    <i class="fas fa-plus-circle fa-2x text-primary mb-2"></i>
                                    <h6 class="small fw-bold mb-0">Tambah Foto Baru</h6>
                                    <button type="button" class="btn btn-link btn-sm text-decoration-none" onclick="document.getElementById('imageInput').click()">Pilih file</button>
                                </div>
                                <div id="imagePreview" class="row g-2 mt-3"></div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                            <div class="card-body p-4 p-md-5">
                                <h5 class="fw-bold mb-4">Gallery Saat Ini</h5>
                                <div class="row g-3">
                                    @forelse($property->images as $image)
                                    <div class="col-4 position-relative current-image-container">
                                        <img src="{{ $image->url }}" class="img-fluid rounded-3 border shadow-sm" style="height: 80px; width: 100%; object-fit: cover;">
                                        <div class="d-flex gap-1 mt-1">
                                            <button type="button" class="btn btn-xs btn-danger w-100 py-1" onclick="confirmDeleteImage({{ $image->id }})">
                                                <i class="fas fa-trash-alt" style="font-size: 10px;"></i>
                                            </button>
                                        </div>
                                    </div>
                                    @empty
                                    <div class="col-12 text-center py-4 text-secondary small">
                                        Belum ada foto yang diunggah.
                                    </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-3 mt-4 border-top pt-4">
                    <a href="{{ route('admin.properties.index') }}" class="btn btn-light rounded-pill px-4">Batal</a>
                    <button type="submit" class="btn btn-primary shadow-primary rounded-pill px-5">
                        <i class="fas fa-save me-2 small"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Hidden Form for Image Deletion -->
<form id="deleteImageForm" action="" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>

<style>
    .shadow-primary { box-shadow: 0 10px 20px -5px rgba(30, 58, 138, 0.4); }
    .btn-xs { padding: 2px 5px; font-size: 10px; border-radius: 4px; }
    .upload-zone:hover { border-color: var(--primary-light); background-color: #fff; cursor: pointer; }
</style>

<script>
    function confirmDeleteImage(imageId) {
        if (confirm('Yakin ingin menghapus foto ini?')) {
            const form = document.getElementById('deleteImageForm');
            form.action = `/admin/properties/images/${imageId}`;
            form.submit();
        }
    }

    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');

    imageInput.addEventListener('change', function() {
        imagePreview.innerHTML = '';
        Array.from(this.files).forEach(file => {
            const reader = new FileReader();
            reader.onload = (e) => {
                const col = document.createElement('div');
                col.className = 'col-4';
                col.innerHTML = `<img src="${e.target.result}" class="img-fluid rounded-3 border shadow-sm" style="height: 60px; width: 100%; object-fit: cover; opacity: 0.7;">`;
                imagePreview.appendChild(col);
            };
            reader.readAsDataURL(file);
        });
    });
</script>
@endsection
