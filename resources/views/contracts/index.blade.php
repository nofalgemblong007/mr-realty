@extends('layouts.admin')

@section('title', 'Lease Contracts - MR Realty')
@section('page_title', 'Lease Contracts')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Lease Contract List</h5>
            <a href="{{ route('contracts.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Add Contract
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tenant</th>
                        <th>Property</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contracts as $contract)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $contract->tenant->tenant_name ?? 'N/A' }}</td>
                        <td>{{ $contract->property->property_name ?? 'N/A' }}</td>
                        <td>{{ $contract->start_date->format('d M Y') }}</td>
                        <td>{{ $contract->end_date->format('d M Y') }}</td>
                        <td>Rp {{ number_format($contract->lease_price, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-{{ $contract->status === 'active' ? 'success' : 'secondary' }}">
                                {{ ucfirst($contract->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('contracts.show', $contract) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('contracts.edit', $contract) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('contracts.destroy', $contract) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No contracts yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $contracts->links() }}</div>
    </div>
</div>
@endsection