@extends('layouts.admin')

@section('title', 'Tambah Properti - MR Realty')

@section('page_title', 'Tambah Properti')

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
                    <h3 class="fw-bold mb-0">Tambah Properti Baru</h3>
                    <p class="text-secondary mb-0">Masukkan detail properti dan unggah foto terbaik.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.properties.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-4">
                    <!-- Left Column: Details -->
                    <div class="col-12 col-lg-7">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden" data-aos="fade-up">
                            <div class="card-body p-4 p-md-5">
                                <h5 class="fw-bold mb-4">Informasi Dasar</h5>
                                <div class="row g-4 mb-4">
                                    <div class="col-md-12">
                                        <label class="form-label fw-bold">Nama Properti <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control bg-light border-0 @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Contoh: Apartemen Menteng Suite" required>
                                        @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Tipe Properti <span class="text-danger">*</span></label>
                                        <select name="type" class="form-select bg-light border-0 @error('type') is-invalid @enderror" required>
                                            <option value="">Pilih Tipe</option>
                                            @php
                                            $types = ['rumah' => 'Rumah', 'apartemen' => 'Apartemen', 'ruko' => 'Ruko', 'kios' => 'Kios', 'office' => 'Office', 'gudang' => 'Gudang', 'tanah' => 'Tanah', 'villa' => 'Villa', 'condotel' => 'Condotel', 'commercial' => 'Commercial Space'];
                                            @endphp
                                            @foreach($types as $key => $val)
                                            <option value="{{ $key }}" {{ old('type') == $key ? 'selected' : '' }}>{{ $val }}</option>
                                            @endforeach
                                        </select>
                                        @error('type') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Harga Sewa <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-0 fw-bold">Rp</span>
                                            <input type="number" name="price" class="form-control bg-light border-0 @error('price') is-invalid @enderror" value="{{ old('price') }}" placeholder="0" required>
                                        </div>
                                        @error('price') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Alamat Lengkap <span class="text-danger">*</span></label>
                                    <textarea name="address" class="form-control bg-light border-0 @error('address') is-invalid @enderror" rows="4" placeholder="Masukkan alamat lengkap properti" required>{{ old('address') }}</textarea>
                                    @error('address') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                                    <select name="status" class="form-select bg-light border-0 @error('status') is-invalid @enderror" required>
                                        <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Tersedia</option>
                                        <option value="rented" {{ old('status') == 'rented' ? 'selected' : '' }}>Disewa</option>
                                        <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                    </select>
                                    @error('status') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Images -->
                    <div class="col-12 col-lg-5">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100" data-aos="fade-up" data-aos-delay="100">
                            <div class="card-body p-4 p-md-5">
                                <h5 class="fw-bold mb-4">Foto Properti</h5>
                                <p class="text-secondary small mb-4">Unggah beberapa foto untuk memberikan gambaran lengkap kepada tenant. Format: JPG, PNG, WEBP. Max 2MB per file.</p>
                                
                                <div class="mb-4">
                                    <div class="upload-zone border-2 border-dashed rounded-4 p-5 text-center transition-all bg-light" id="dropZone">
                                        <input type="file" name="images[]" id="imageInput" class="d-none" multiple accept="image/jpeg,image/png,image/webp">
                                        <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
                                        <h6 class="fw-bold">Klik atau seret foto ke sini</h6>
                                        <p class="text-secondary small mb-0">Hingga 5 foto sekaligus</p>
                                        <button type="button" class="btn btn-primary btn-sm mt-3 rounded-pill px-4" onclick="document.getElementById('imageInput').click()">Pilih File</button>
                                    </div>
                                    @error('images.*') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
                                </div>

                                <div id="imagePreview" class="row g-2">
                                    <!-- Previews will appear here -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-3 mt-4 border-top pt-4">
                    <a href="{{ route('admin.properties.index') }}" class="btn btn-light rounded-pill px-4">Batal</a>
                    <button type="submit" class="btn btn-primary shadow-primary rounded-pill px-5">
                        <i class="fas fa-save me-2 small"></i> Simpan Properti
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .shadow-primary { box-shadow: 0 10px 20px -5px rgba(30, 58, 138, 0.4); }
    .upload-zone:hover { border-color: var(--primary-light); background-color: #fff; cursor: pointer; }
    .preview-container { position: relative; }
    .preview-remove { 
        position: absolute; top: 5px; right: 5px; 
        background: rgba(239, 68, 68, 0.8); color: white; 
        border: none; border-radius: 50%; width: 24px; height: 24px; 
        display: flex; align-items: center; justify-content: center; font-size: 10px;
        transition: all 0.2s;
    }
    .preview-remove:hover { background: #ef4444; transform: scale(1.1); }
</style>

<script>
    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');
    const dropZone = document.getElementById('dropZone');

    imageInput.addEventListener('change', handleFiles);

    function handleFiles() {
        imagePreview.innerHTML = '';
        const files = Array.from(this.files);
        
        files.forEach((file, index) => {
            if (!file.type.startsWith('image/')) return;

            const reader = new FileReader();
            reader.onload = (e) => {
                const col = document.createElement('div');
                col.className = 'col-4 preview-container';
                col.innerHTML = `
                    <img src="${e.target.result}" class="img-fluid rounded-3 shadow-sm border" style="height: 100px; width: 100%; object-fit: cover;">
                    <button type="button" class="preview-remove" onclick="removePreview(${index})">
                        <i class="fas fa-times"></i>
                    </button>
                `;
                imagePreview.appendChild(col);
            };
            reader.readAsDataURL(file);
        });
    }

    // Basic drag and drop
    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('border-primary');
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('border-primary');
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-primary');
        imageInput.files = e.dataTransfer.files;
        handleFiles.call(imageInput);
    });

    function removePreview(index) {
        // In a more complex app, we'd manage a DataTransfer object to actually remove from input
        // For simplicity, we just clear and inform the user they should re-select if they made a mistake
        alert('Untuk menghapus file spesifik, silakan pilih ulang file yang ingin diunggah.');
        imageInput.value = '';
        imagePreview.innerHTML = '';
    }
</script>
@endsection
