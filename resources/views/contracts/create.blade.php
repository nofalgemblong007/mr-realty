@extends('layouts.admin')

@section('title', 'Create Lease Contract - MR Realty')
@section('page_title', 'Create Lease Contract')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Add New Lease Contract</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('contracts.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tenant_id" class="form-label">Tenant *</label>
                        <select class="form-control" id="tenant_id" name="tenant_id" required>
                            <option value="">Select Tenant</option>
                            @foreach($tenants as $tenant)
                            <option value="{{ $tenant->id }}">{{ $tenant->tenant_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="property_id" class="form-label">Property *</label>
                        <select class="form-control" id="property_id" name="property_id" required>
                            <option value="">Select Property</option>
                            @foreach($properties as $property)
                            <option value="{{ $property->id }}">{{ $property->property_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="start_date" class="form-label">Start Date *</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="end_date" class="form-label">End Date *</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="lease_price" class="form-label">Lease Price *</label>
                        <input type="number" class="form-control" id="lease_price" name="lease_price" required>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label for="notes" class="form-label">Notes</label>
                <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Create Contract</button>
                <a href="{{ route('contracts.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection