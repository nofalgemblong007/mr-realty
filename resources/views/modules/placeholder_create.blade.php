@extends('layouts.app')

@section('header', 'Create New Item')

@section('content')
<div class="bg-white border rounded shadow p-10 text-center">
    <i class="fas fa-tools fa-5x text-gray-300 mb-4"></i>
    <h2 class="text-2xl font-bold text-gray-700">Under Construction</h2>
    <p class="text-gray-500 mt-2">The form to create a new item is currently being developed.</p>
    <div class="mt-6">
        <a href="{{ url()->previous() }}" class="text-blue-600 hover:underline">
            <i class="fas fa-arrow-left mr-1"></i> Go Back
        </a>
    </div>
</div>
@endsection
