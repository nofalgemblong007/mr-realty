@extends('layouts.admin')

@section('title', 'Property Detail - MR Realty')
@section('page_title', 'Property Detail')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Property Information</h5>
            <a href="{{ route('properties.index') }}" class="btn btn-secondary btn-sm">Back to List</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <th width="35%">Property Name</th>
                        <td>{{ $property->property_name }}</td>
                    </tr>
                    <tr>
                        <th>Location</th>
                        <td>{{ $property->location ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Floor</th>
                        <td>{{ $property->floor ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Unit Number</th>
                        <td>{{ $property->unit_number ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Rental Price</th>
                        <td>Rp {{ number_format($property->rental_price, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Description</th>
                        <td>{{ $property->description ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('properties.edit', $property) }}" class="btn btn-warning">Edit</a>
    <form action="{{ route('properties.destroy', $property) }}" method="POST" class="d-inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
    </form>
</div>
@endsection