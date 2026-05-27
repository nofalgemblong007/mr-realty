@extends('layouts.app')

@section('header', 'Catat Pembayaran Baru')

@section('content')
<div class="bg-white border rounded shadow p-6">
    <form action="{{ route('payments.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="mb-4 md:col-span-2">
                <label class="block text-gray-700 text-sm font-bold mb-2">Pilih Kontrak Aktif</label>
                <select name="rental_contract_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                    <option value="">-- Pilih Kontrak --</option>
                    @foreach($contracts as $contract)
                        <option value="{{ $contract->id }}">{{ $contract->contract_number }} - {{ $contract->tenant->name }} ({{ $contract->property->name }})</option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Jumlah Pembayaran (IDR)</label>
                <input type="number" name="amount" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required placeholder="Contoh: 5000000">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Bulan Ke- (Cicilan)</label>
                <input type="number" name="period_month" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required placeholder="Contoh: 1">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Tanggal Bayar</label>
                <input type="date" name="paid_date" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required value="{{ date('Y-m-d') }}">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Metode Pembayaran</label>
                <select name="payment_method" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    <option value="transfer">Transfer Bank</option>
                    <option value="cash">Tunai</option>
                    <option value="check">Cek</option>
                    <option value="other">Lainnya</option>
                </select>
            </div>
        </div>

        <div class="flex items-center justify-end mt-6">
            <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-6 rounded focus:outline-none focus:shadow-outline transition duration-200">
                Simpan Record Pembayaran
            </button>
        </div>
    </form>
</div>
@endsection
