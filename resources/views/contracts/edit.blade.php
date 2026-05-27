@extends('layouts.admin')

@section('title', 'Edit Lease Contract - MR Realty')
@section('page_title', 'Edit Lease Contract')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Edit Lease Contract</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('contracts.update', $contract) }}">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tenant_id" class="form-label">Tenant *</label>
                        <select class="form-control" id="tenant_id" name="tenant_id" required>
                            @foreach($tenants as $tenant)
                            <option value="{{ $tenant->id }}" {{ $contract->tenant_id == $tenant->id ? 'selected' : '' }}>
                                {{ $tenant->tenant_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="property_id" class="form-label">Property *</label>
                        <select class="form-control" id="property_id" name="property_id" required>
                            @foreach($properties as $property)
                            <option value="{{ $property->id }}" {{ $contract->property_id == $property->id ? 'selected' : '' }}>
                                {{ $property->property_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="start_date" class="form-label">Start Date *</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $contract->start_date->format('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="end_date" class="form-label">End Date *</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $contract->end_date->format('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="lease_price" class="form-label">Lease Price *</label>
                        <input type="number" class="form-control" id="lease_price" name="lease_price" value="{{ $contract->lease_price }}" required>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status *</label>
                        <select class="form-control" id="status" name="status" required>
                            <option value="active" {{ $contract->status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="expired" {{ $contract->status == 'expired' ? 'selected' : '' }}>Expired</option>
                            <option value="terminated" {{ $contract->status == 'terminated' ? 'selected' : '' }}>Terminated</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label for="notes" class="form-label">Notes</label>
                <textarea class="form-control" id="notes" name="notes" rows="3">{{ $contract->notes }}</textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update Contract</button>
                <a href="{{ route('contracts.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection