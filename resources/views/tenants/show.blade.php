@extends('layouts.admin')

@section('title', 'Tenant Detail - MR Realty')
@section('page_title', 'Tenant Detail')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Tenant Information</h5>
            <a href="{{ route('tenants.index') }}" class="btn btn-secondary btn-sm">Back to List</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <th width="35%">Tenant Name</th>
                        <td>{{ $tenant->tenant_name }}</td>
                    </tr>
                    <tr>
                        <th>Company Name</th>
                        <td>{{ $tenant->company_name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $tenant->email }}</td>
                    </tr>
                    <tr>
                        <th>Phone</th>
                        <td>{{ $tenant->phone }}</td>
                    </tr>
                    <tr>
                        <th>Address</th>
                        <td>{{ $tenant->address ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Notes</th>
                        <td>{{ $tenant->notes ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('tenants.edit', $tenant) }}" class="btn btn-warning">Edit</a>
    <form action="{{ route('tenants.destroy', $tenant) }}" method="POST" class="d-inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
    </form>
</div>
@endsection