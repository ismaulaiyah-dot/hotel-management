<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'proof_image' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'bank_name' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'proof_image.required' => 'Bukti pembayaran wajib diupload.',
            'proof_image.mimes' => 'Bukti pembayaran hanya boleh format JPG, JPEG, atau PNG.',
            'proof_image.max' => 'Ukuran file maksimal 2 MB.',
        ];
    }
}