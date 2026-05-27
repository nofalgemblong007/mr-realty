@extends('layouts.admin')

@section('title', 'Properties - MR Realty')
@section('page_title', 'Properties')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Property List</h5>
            <a href="{{ route('properties.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Add Property
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Property Name</th>
                        <th>Location</th>
                        <th>Floor</th>
                        <th>Unit</th>
                        <th>Rental Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($properties as $property)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $property->property_name }}</td>
                        <td>{{ $property->location ?? '-' }}</td>
                        <td>{{ $property->floor ?? '-' }}</td>
                        <td>{{ $property->unit_number ?? '-' }}</td>
                        <td>Rp {{ number_format($property->rental_price, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('properties.show', $property) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('properties.edit', $property) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('properties.destroy', $property) }}" method="POST" class="d-inline">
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
                        <td colspan="7" class="text-center text-muted py-4">No properties yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $properties->links() }}</div>
    </div>
</div>
@endsection