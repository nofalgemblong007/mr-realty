@extends('layouts.admin')

@section('title', 'Kelola Kontrak - MR Realty')

@section('page_title', 'Kelola Kontrak')

@section('content')
<div class="container-fluid p-0">
    <!-- Header Section -->
    <div class="d-md-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Manajemen Kontrak</h3>
            <p class="text-secondary mb-0">Pantau dan kelola masa berlaku kontrak seluruh tenant.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="{{ route('admin.contracts.create') }}" class="btn btn-primary shadow-primary rounded-pill px-4">
                <i class="fas fa-plus me-2 small"></i> Buat Kontrak
            </a>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <form method="GET" class="row g-3">
                <div class="col-12 col-md-3">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-search text-secondary"></i></span>
                        <input type="text" name="search" class="form-control bg-light border-0" placeholder="Cari tenant..." value="{{ $search }}">
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <select name="status" class="form-select bg-light border-0">
                        <option value="">Semua Status</option>
                        <option value="active" {{ $status == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="expiring" {{ $status == 'expiring' ? 'selected' : '' }}>Segera Habis</option>
                        <option value="urgent" {{ $status == 'urgent' ? 'selected' : '' }}>Mendesak</option>
                        <option value="expired" {{ $status == 'expired' ? 'selected' : '' }}>Expired</option>
                    </select>
                </div>
                <div class="col-12 col-md-3">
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
                        Terapkan Filter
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
                            <th class="ps-4 border-0 text-uppercase small fw-bold text-secondary">Tenant & Properti</th>
                            <th class="border-0 text-uppercase small fw-bold text-secondary">Periode Kontrak</th>
                            <th class="border-0 text-uppercase small fw-bold text-secondary">Nilai Sewa</th>
                            <th class="border-0 text-uppercase small fw-bold text-secondary">Status</th>
                            <th class="border-0 text-uppercase small fw-bold text-secondary">Sisa Hari</th>
                            <th class="pe-4 border-0 text-end text-uppercase small fw-bold text-secondary">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($contracts as $contract)
                        <tr data-aos="fade-up">
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary bg-opacity-10 text-primary rounded-circle p-2 me-3 d-none d-sm-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="fas fa-file-contract small"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $contract->tenant->name }}</div>
                                        <div class="text-primary small fw-medium">{{ $contract->property->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="text-dark small"><i class="fas fa-calendar-day me-1 opacity-50"></i> {{ $contract->start_date->format('d/m/Y') }} - {{ $contract->end_date->format('d/m/Y') }}</div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $contract->formatted_price }}</div>
                            </td>
                            <td>
                                @php
                                $statusConfig = [
                                    'active' => ['class' => 'success', 'label' => 'Aktif'],
                                    'expiring' => ['class' => 'warning', 'label' => 'Segera Habis'],
                                    'urgent' => ['class' => 'orange', 'label' => 'Mendesak'],
                                    'expired' => ['class' => 'danger', 'label' => 'Expired']
                                ][$contract->status] ?? ['class' => 'secondary', 'label' => $contract->status];
                                @endphp
                                <span class="badge bg-{{ $statusConfig['class'] }} bg-opacity-10 text-{{ $statusConfig['class'] }} rounded-pill px-3 py-2">
                                    {{ $statusConfig['label'] }}
                                </span>
                            </td>
                            <td>
                                @if($contract->remaining_days < 0)
                                <span class="text-danger small fw-bold"><i class="fas fa-circle-xmark me-1"></i> Expired {{ abs($contract->remaining_days) }} hari</span>
                                @elseif($contract->remaining_days == 0)
                                <span class="text-danger small fw-bold pulse-animation"><i class="fas fa-clock me-1"></i> Hari ini!</span>
                                @else
                                <div class="fw-bold text-dark">{{ $contract->remaining_days }} hari</div>
                                @endif
                            </td>
                            <td class="pe-4 text-end">
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm rounded-circle shadow-sm" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-v text-secondary"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4">
                                        <li><a class="dropdown-item py-2" href="{{ route('admin.contracts.show', $contract->id) }}"><i class="fas fa-eye me-2 opacity-50"></i> Detail</a></li>
                                        <li><a class="dropdown-item py-2" href="{{ route('admin.contracts.edit', $contract->id) }}"><i class="fas fa-edit me-2 opacity-50"></i> Edit</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('admin.contracts.destroy', $contract->id) }}" method="POST" onsubmit="return confirm('Yakin hapus kontrak ini?')">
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
                            <td colspan="6" class="text-center py-5">
                                <img src="https://illustrations.popsy.co/blue/notes.svg" alt="Empty" style="width: 150px;" class="mb-3 opacity-50">
                                <p class="text-secondary mb-0">Belum ada kontrak yang terdaftar.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($contracts->hasPages())
        <div class="card-footer bg-white border-0 p-4">
            {{ $contracts->links() }}
        </div>
        @endif
    </div>
</div>

<style>
    .shadow-primary {
        box-shadow: 0 10px 20px -5px rgba(30, 58, 138, 0.4);
    }
    .bg-orange { background-color: #f97316; }
    .text-orange { color: #f97316; }
    .pulse-animation {
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0% { opacity: 1; }
        50% { opacity: 0.5; }
        100% { opacity: 1; }
    }
</style>
@endsection
