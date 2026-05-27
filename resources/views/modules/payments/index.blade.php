@extends('layouts.app')

@section('header', 'Payments')

@section('content')
<div class="bg-white border rounded shadow">
    <div class="border-b p-3 flex justify-between items-center">
        <h5 class="font-bold uppercase text-gray-600">Payment List</h5>
        <a href="{{ route('payments.create') }}" class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded text-sm">
            Record Payment
        </a>
    </div>
    <div class="p-5">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr>
                    <th class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">Invoice #</th>
                    <th class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">Tenant</th>
                    <th class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">Amount</th>
                    <th class="py-4 px-6 bg-grey-lightest font-bold uppercase text-sm text-grey-dark border-b border-grey-light">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                <tr class="hover:bg-grey-lighter">
                    <td class="py-4 px-6 border-b border-grey-light">{{ $payment->invoice_number }}</td>
                    <td class="py-4 px-6 border-b border-grey-light">{{ $payment->rentalContract->tenant->name }}</td>
                    <td class="py-4 px-6 border-b border-grey-light">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                    <td class="py-4 px-6 border-b border-grey-light">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $payment->status == 'paid' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ ucfirst($payment->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-4 px-6 border-b border-grey-light text-center">No payments found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">
            {{ $payments->links() }}
        </div>
    </div>
</div>
@endsection
