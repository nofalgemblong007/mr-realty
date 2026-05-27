@extends('layouts.admin')

@section('title', 'Laporan Kontrak - MR Realty')

@section('page_title', 'Laporan')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-md-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Laporan Kontrak 📊</h3>
            <p class="text-secondary mb-0">Analisis dan ekspor data kontrak properti Anda.</p>
        </div>
        <div class="mt-3 mt-md-0 d-flex gap-2">
            <div class="dropdown">
                <button class="btn btn-primary shadow-primary rounded-pill px-4 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-download me-2 small"></i> Ekspor Data
                </button>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4">
                    <li><a class="dropdown-item py-2" href="{{ route('admin.reports.excel', request()->all()) }}"><i class="fas fa-file-excel me-2 text-success"></i> Excel (.xlsx)</a></li>
                    <li><a class="dropdown-item py-2" href="{{ route('admin.reports.csv', request()->all()) }}"><i class="fas fa-file-csv me-2 text-info"></i> CSV (.csv)</a></li>
                    <li><a class="dropdown-item py-2" href="{{ route('admin.reports.pdf', request()->all()) }}"><i class="fas fa-file-pdf me-2 text-danger"></i> PDF (.pdf)</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-primary text-white">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="icon-shape bg-white bg-opacity-20 rounded-circle p-3 me-3">
                        <i class="fas fa-file-signature fa-xl"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 opacity-75">Jumlah Kontrak</h6>
                        <h2 class="fw-bold mb-0">{{ $summary['count'] }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-success text-white">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="icon-shape bg-white bg-opacity-20 rounded-circle p-3 me-3">
                        <i class="fas fa-money-bill-wave fa-xl"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 opacity-75">Total Nilai Sewa</h6>
                        <h2 class="fw-bold mb-0">Rp {{ number_format($summary['total_value'], 0, ',', '.') }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4" data-aos="fade-up">
        <div class="card-body p-4">
            <form method="GET" class="row g-3">
                <div class="col-12 col-md-3">
                    <label class="form-label small fw-bold">Tanggal Mulai</label>
                    <input type="date" name="start_date" class="form-control bg-light border-0" value="{{ $filters['start_date'] }}">
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label small fw-bold">Tanggal Selesai</label>
                    <input type="date" name="end_date" class="form-control bg-light border-0" value="{{ $filters['end_date'] }}">
                </div>
                <div class="col-12 col-md-2">
                    <label class="form-label small fw-bold">Status</label>
                    <select name="status" class="form-select bg-light border-0">
                        <option value="">Semua</option>
                        <option value="active" {{ $filters['status'] == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="expiring" {{ $filters['status'] == 'expiring' ? 'selected' : '' }}>Segera Habis</option>
                        <option value="expired" {{ $filters['status'] == 'expired' ? 'selected' : '' }}>Expired</option>
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <label class="form-label small fw-bold">Marketing</label>
                    <select name="marketing_id" class="form-select bg-light border-0">
                        <option value="">Semua</option>
                        @foreach($marketings as $m)
                        <option value="{{ $m->id }}" {{ $filters['marketing_id'] == $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 rounded-pill">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden" data-aos="fade-up">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 border-0 text-uppercase small fw-bold text-secondary">Tenant</th>
                            <th class="border-0 text-uppercase small fw-bold text-secondary">Properti</th>
                            <th class="border-0 text-uppercase small fw-bold text-secondary">Masa Sewa</th>
                            <th class="border-0 text-uppercase small fw-bold text-secondary">Nilai Sewa</th>
                            <th class="border-0 text-uppercase small fw-bold text-secondary">Marketing</th>
                            <th class="pe-4 border-0 text-uppercase small fw-bold text-secondary text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($contracts as $contract)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $contract->tenant->name }}</div>
                                <div class="text-secondary small">{{ $contract->tenant->phone }}</div>
                            </td>
                            <td>
                                <div class="text-dark fw-medium">{{ $contract->property->name }}</div>
                            </td>
                            <td>
                                <div class="small">{{ $contract->start_date->format('d/m/y') }} - {{ $contract->end_date->format('d/m/y') }}</div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $contract->formatted_price }}</div>
                            </td>
                            <td>
                                <div class="small">{{ $contract->marketing->name ?? '-' }}</div>
                            </td>
                            <td class="pe-4 text-center">
                                @php
                                $statusClass = ['active' => 'success', 'expiring' => 'warning', 'urgent' => 'danger', 'expired' => 'secondary'][$contract->status] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $statusClass }} bg-opacity-10 text-{{ $statusClass }} rounded-pill px-3">
                                    {{ ucfirst($contract->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">Data tidak ditemukan.</td>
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
    .shadow-primary { box-shadow: 0 10px 20px -5px rgba(30, 58, 138, 0.4); }
    .icon-shape { width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; }
</style>
@endsection
