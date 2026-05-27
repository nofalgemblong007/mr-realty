@extends('layouts.app')

@section('header', 'Tenants')

@section('content')
<div class="bg-white border rounded shadow">
    <div class="border-b p-3 flex justify-between items-center">
        <h5 class="font-bold uppercase text-gray-600">Tenant List</h5>
        <a href="{{ route('tenants.create') }}" class="bg-pink-600 hover:bg-pink-700 text-white font-bold py-2 px-4 rounded text-sm">
            Add New Tenant
        </a>
    </div>
    <div class="p-5">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr>
                    <th class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">Name</th>
                    <th class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">Email</th>
                    <th class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">Phone</th>
                    <th class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">Occupation</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tenants as $tenant)
                <tr class="hover:bg-grey-lighter">
                    <td class="py-4 px-6 border-b border-grey-light">{{ $tenant->name }}</td>
                    <td class="py-4 px-6 border-b border-grey-light">{{ $tenant->email }}</td>
                    <td class="py-4 px-6 border-b border-grey-light">{{ $tenant->phone }}</td>
                    <td class="py-4 px-6 border-b border-grey-light">{{ $tenant->occupation }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-4 px-6 border-b border-grey-light text-center">No tenants found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">
            {{ $tenants->links() }}
        </div>
    </div>
</div>
@endsection
