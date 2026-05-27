@extends('layouts.app')

@section('header', 'Properties')

@section('content')
<div class="bg-white border rounded shadow">
    <div class="border-b p-3 flex justify-between items-center">
        <h5 class="font-bold uppercase text-gray-600">Property List</h5>
        <a href="{{ route('properties.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
            Add New Property
        </a>
    </div>
    <div class="p-5">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr>
                    <th class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">Name</th>
                    <th class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">Type</th>
                    <th class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">Price</th>
                    <th class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($properties as $property)
                <tr class="hover:bg-grey-lighter">
                    <td class="py-4 px-6 border-b border-grey-light">{{ $property->name }}</td>
                    <td class="py-4 px-6 border-b border-grey-light">{{ ucfirst($property->type) }}</td>
                    <td class="py-4 px-6 border-b border-grey-light">Rp {{ number_format($property->price_monthly, 0, ',', '.') }}</td>
                    <td class="py-4 px-6 border-b border-grey-light">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $property->status == 'available' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ ucfirst($property->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-4 px-6 border-b border-grey-light text-center">No properties found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">
            {{ $properties->links() }}
        </div>
    </div>
</div>
@endsection
