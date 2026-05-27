@extends('layouts.admin')

@section('title', 'Contract Detail - MR Realty')
@section('page_title', 'Contract Detail')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Contract Information</h5>
            <a href="{{ route('contracts.index') }}" class="btn btn-secondary btn-sm">Back to List</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <th width="35%">Tenant</th>
                        <td>{{ $contract->tenant->tenant_name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Property</th>
                        <td>{{ $contract->property->property_name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Start Date</th>
                        <td>{{ $contract->start_date->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <th>End Date</th>
                        <td>{{ $contract->end_date->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <th>Lease Price</th>
                        <td>Rp {{ number_format($contract->lease_price, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <span class="badge bg-{{ $contract->status === 'active' ? 'success' : 'secondary' }}">
                                {{ ucfirst($contract->status) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Notes</th>
                        <td>{{ $contract->notes ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('contracts.edit', $contract) }}" class="btn btn-warning">Edit</a>
    <form action="{{ route('contracts.destroy', $contract) }}" method="POST" class="d-inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
    </form>
</div>
@endsection