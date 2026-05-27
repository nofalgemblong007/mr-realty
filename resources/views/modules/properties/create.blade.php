@extends('layouts.app')

@section('header', 'Tambah Properti Baru')

@section('content')
<div class="bg-white border rounded shadow p-6">
    <form action="{{ route('properties.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Properti</label>
                <input type="text" name="name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required placeholder="Contoh: Apartemen Menteng Unit 10">
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Tipe Properti</label>
                <select name="type" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    <option value="house">Rumah</option>
                    <option value="apartment">Apartemen</option>
                    <option value="shophouse">Ruko</option>
                    <option value="warehouse">Gudang</option>
                    <option value="land">Tanah</option>
                    <option value="office">Kantor</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Kota</label>
                <input type="text" name="city" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required placeholder="Jakarta Pusat">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Harga Sewa (Bulanan)</label>
                <input type="number" name="price_monthly" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required placeholder="5000000">
            </div>

            <div class="mb-4 md:col-span-2">
                <label class="block text-gray-700 text-sm font-bold mb-2">Alamat Lengkap</label>
                <textarea name="address" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required></textarea>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Status</label>
                <select name="status" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    <option value="available">Tersedia</option>
                    <option value="rented">Disewa</option>
                    <option value="maintenance">Maintenance</option>
                    <option value="sold">Terjual</option>
                </select>
            </div>
        </div>

        <div class="flex items-center justify-end mt-6">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded focus:outline-none focus:shadow-outline transition duration-200">
                Simpan Properti
            </button>
        </div>
    </form>
</div>
@endsection
