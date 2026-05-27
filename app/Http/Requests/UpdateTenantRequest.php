<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTenantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:tenants,email,' . $this->route('tenant')?->id,
            'phone' => 'required|string|min:10|max:15',
            'address' => 'nullable|string',
            'marketing_id' => 'required|exists:users,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama tenant wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'phone.required' => 'Nomor HP wajib diisi.',
            'phone.min' => 'Nomor WhatsApp terlalu pendek.',
            'phone.max' => 'Nomor WhatsApp terlalu panjang.',
            'marketing_id.required' => 'PIC Marketing wajib dipilih.',
            'marketing_id.exists' => 'Marketing tidak ditemukan.',
        ];
    }
}