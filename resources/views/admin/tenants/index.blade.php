@extends('layouts.admin')

@section('title', 'Kelola Tenant - MR Realty')

@section('page_title', 'Kelola Tenant')

@section('content')
<div class="container-fluid p-0">
    <!-- Header Section -->
    <div class="d-md-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Manajemen Tenant</h3>
            <p class="text-secondary mb-0">Kelola informasi penyewa dan riwayat kontrak mereka.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="{{ route('admin.tenants.create') }}" class="btn btn-primary shadow-primary rounded-pill px-4">
                <i class="fas fa-plus me-2 small"></i> Tambah Tenant
            </a>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <form method="GET" class="row g-3">
                <div class="col-12 col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-search text-secondary"></i></span>
                        <input type="text" name="search" class="form-control bg-light border-0" placeholder="Cari nama, email, atau telepon..." value="{{ $search }}">
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <select name="marketing_id" class="form-select bg-light border-0">
                        <option value="">Semua Marketing</option>
                        @foreach($marketings as $marketing)
                        <option value="{{ $marketing->id }}" {{ $marketingId == $marketing->id ? 'selected' : '' }}>
                            {{ $marketing->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <button type="submit" class="btn btn-primary w-100 rounded-pill">
                        Filter Hasil
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table Section -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 border-0 text-uppercase small fw-bold text-secondary">Informasi Tenant</th>
                            <th class="border-0 text-uppercase small fw-bold text-secondary">Kontak</th>
                            <th class="border-0 text-uppercase small fw-bold text-secondary">PIC Marketing</th>
                            <th class="border-0 text-uppercase small fw-bold text-secondary">Status Kontrak</th>
                            <th class="pe-4 border-0 text-end text-uppercase small fw-bold text-secondary">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tenants as $tenant)
                        <tr data-aos="fade-up">
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-md bg-primary bg-opacity-10 text-primary rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                        <i class="fas fa-user-circle fa-xl"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $tenant->name }}</div>
                                        <div class="text-secondary small">{{ $tenant->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="{{ $tenant->whatsapp_url }}" target="_blank" class="btn btn-outline-success btn-sm rounded-pill px-3">
                                    <i class="fab fa-whatsapp me-1"></i> {{ $tenant->phone }}
                                </a>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($tenant->marketing->name ?? 'None') }}&background=f8fafc&color=1e3a8a" class="rounded-circle me-2" width="24" height="24">
                                    <span class="text-dark fw-medium">{{ $tenant->marketing->name ?? '-' }}</span>
                                </div>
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
                                @endphp
                                <div class="badge bg-{{ $statusClass }} bg-opacity-10 text-{{ $statusClass }} rounded-pill px-3 py-2">
                                    {{ $tenant->activeContract->property->name }}
                                </div>
                                @else
                                <span class="text-secondary small italic">Tidak ada kontrak aktif</span>
                                @endif
                            </td>
                            <td class="pe-4 text-end">
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm rounded-circle shadow-sm" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-v text-secondary"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4">
                                        <li><a class="dropdown-item py-2" href="{{ route('admin.tenants.show', $tenant->id) }}"><i class="fas fa-eye me-2 opacity-50"></i> Detail</a></li>
                                        <li><a class="dropdown-item py-2" href="{{ route('admin.tenants.edit', $tenant->id) }}"><i class="fas fa-edit me-2 opacity-50"></i> Edit</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('admin.tenants.destroy', $tenant->id) }}" method="POST" onsubmit="return confirm('Yakin hapus tenant ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item py-2 text-danger">
                                                    <i class="fas fa-trash me-2 opacity-50"></i> Hapus
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <img src="https://illustrations.popsy.co/blue/customer-service.svg" alt="Empty" style="width: 150px;" class="mb-3 opacity-50">
                                <p class="text-secondary mb-0">Belum ada tenant yang terdaftar.</p>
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
    .shadow-primary {
        box-shadow: 0 10px 20px -5px rgba(30, 58, 138, 0.4);
    }
    .dropdown-item:active {
        background-color: var(--primary-color);
    }
</style>
@endsection
