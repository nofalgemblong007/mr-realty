<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePropertyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'type' => 'required|in:rumah,apartemen,ruko,kios,office,gudang,tanah,villa,condotel,commercial',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:available,rented,maintenance',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama property wajib diisi.',
            'address.required' => 'Alamat property wajib diisi.',
            'type.required' => 'Tipe property wajib dipilih.',
            'type.in' => 'Tipe property tidak valid.',
            'price.required' => 'Harga sewa wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min' => 'Harga tidak boleh negatif.',
            'status.required' => 'Status property wajib dipilih.',
            'status.in' => 'Status property tidak valid.',
        ];
    }
}