@extends('layouts.admin')

@section('title', 'Kelola Marketing - MR Realty')

@section('page_title', 'Kelola Marketing')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-md-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Kelola Marketing 👔</h3>
            <p class="text-secondary mb-0">Kelola akun marketing dan pantau kinerja mereka.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="{{ route('admin.marketing.create') }}" class="btn btn-primary rounded-pill px-4">
                <i class="fas fa-plus me-2"></i> Tambah Marketing
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden" data-aos="fade-up">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="icon-shape bg-primary bg-opacity-10 text-primary rounded-4 p-3 me-3">
                            <i class="fas fa-users fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="text-secondary mb-0">Total Marketing</h6>
                            <h4 class="fw-bold mb-0">{{ $marketings->total() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden" data-aos="fade-up">
        <div class="card-header border-0 bg-transparent p-4 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0">Daftar Marketing</h5>
            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">{{ $marketings->total() }} marketing</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 border-0 text-uppercase small fw-bold text-secondary">Nama</th>
                            <th class="border-0 text-uppercase small fw-bold text-secondary">Email</th>
                            <th class="border-0 text-uppercase small fw-bold text-secondary">No. HP</th>
                            <th class="border-0 text-uppercase small fw-bold text-secondary">Tenant</th>
                            <th class="pe-4 border-0 text-uppercase small fw-bold text-secondary text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($marketings as $marketing)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary bg-opacity-10 text-primary rounded-circle me-3 d-flex align-items-center justify-content-center">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="fw-bold text-dark">{{ $marketing->name }}</div>
                                </div>
                            </td>
                            <td>
                                <div class="text-dark">{{ $marketing->email }}</div>
                            </td>
                            <td>
                                <div class="text-dark">{{ $marketing->phone ?? '-' }}</div>
                            </td>
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">
                                    {{ $marketing->tenants_count }} tenant
                                </span>
                            </td>
                            <td class="pe-4 text-end">
                                <div class="d-flex gap-2 justify-content-end">
                                    <a href="{{ route('admin.marketing.edit', $marketing->id) }}" class="btn btn-warning btn-sm rounded-pill px-3" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.marketing.destroy', $marketing->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3" title="Hapus" onclick="return confirm('Yakin hapus?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="mb-3">
                                    <i class="fas fa-users fa-3x text-secondary opacity-25"></i>
                                </div>
                                <h6 class="text-secondary mb-1">Belum ada marketing</h6>
                                <p class="text-secondary small mb-0">Tambahkan marketing pertama Anda.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($marketings->hasPages())
        <div class="card-footer bg-white border-0 p-4">
            {{ $marketings->links() }}
        </div>
        @endif
    </div>
</div>

<style>
    .icon-shape { width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; }
    .avatar-sm { width: 40px; height: 40px; }
</style>
@endsection