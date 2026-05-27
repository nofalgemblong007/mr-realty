@extends('layouts.admin')

@section('title', 'Edit Property - MR Realty')
@section('page_title', 'Edit Property')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Edit Property</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('properties.update', $property) }}">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="property_name" class="form-label">Property Name *</label>
                        <input type="text" class="form-control" id="property_name" name="property_name" value="{{ $property->property_name }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="location" class="form-label">Location</label>
                        <input type="text" class="form-control" id="location" name="location" value="{{ $property->location }}">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="floor" class="form-label">Floor</label>
                        <input type="text" class="form-control" id="floor" name="floor" value="{{ $property->floor }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="unit_number" class="form-label">Unit Number</label>
                        <input type="text" class="form-control" id="unit_number" name="unit_number" value="{{ $property->unit_number }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="rental_price" class="form-label">Rental Price *</label>
                        <input type="number" class="form-control" id="rental_price" name="rental_price" value="{{ $property->rental_price }}" required>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3">{{ $property->description }}</textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update Property</button>
                <a href="{{ route('properties.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection