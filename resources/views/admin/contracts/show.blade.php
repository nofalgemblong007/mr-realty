@extends('layouts.admin')

@section('title', 'Detail Kontrak - MR Realty')

@section('page_title', 'Detail Kontrak')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-file-contract me-2"></i>Detail Kontrak</h5>
        <div>
            <a href="{{ route('admin.contracts.edit', $contract->id) }}" class="btn btn-warning">
                <i class="fas fa-edit me-1"></i> Edit
            </a>
            <a href="{{ route('admin.contracts.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <th width="150">Tenant</th>
                        <td>{{ $contract->tenant->name }}</td>
                    </tr>
                    <tr>
                        <th>Property</th>
                        <td>{{ $contract->property->name }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Mulai</th>
                        <td>{{ $contract->start_date }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Berakhir</th>
                        <td>{{ $contract->end_date }}</td>
                    </tr>
                    <tr>
                        <th>Harga Sewa</th>
                        <td>Rp {{ number_format($contract->price, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <span class="badge bg-{{ $contract->status == 'active' ? 'success' : ($contract->status == 'expired' ? 'danger' : ($contract->status == 'urgent' ? 'orange' : 'warning')) }}">
                                {{ ucfirst($contract->status) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Catatan</th>
                        <td>{{ $contract->notes ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection