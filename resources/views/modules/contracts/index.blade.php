@extends('layouts.app')

@section('header', 'Rental Contracts')

@section('content')
<div class="bg-white border rounded shadow">
    <div class="border-b p-3 flex justify-between items-center">
        <h5 class="font-bold uppercase text-gray-600">Contract List</h5>
        <a href="{{ route('contracts.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">
            Create Contract
        </a>
    </div>
    <div class="p-5">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr>
                    <th class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">Contract #</th>
                    <th class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">Property</th>
                    <th class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">Tenant</th>
                    <th class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($contracts as $contract)
                <tr class="hover:bg-grey-lighter">
                    <td class="py-4 px-6 border-b border-grey-light">{{ $contract->contract_number }}</td>
                    <td class="py-4 px-6 border-b border-grey-light">{{ $contract->property_name }}</td>
                    <td class="py-4 px-6 border-b border-grey-light">{{ $contract->tenant_name }}</td>
                    <td class="py-4 px-6 border-b border-grey-light">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                            {{ ucfirst($contract->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-4 px-6 border-b border-grey-light text-center">No contracts found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">
            {{ $contracts->links() }}
        </div>
    </div>
</div>
@endsection
