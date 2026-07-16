<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $roomId = $this->route('room')?->id;

        return [
            'room_type_id' => ['required', 'exists:room_types,id'],
            'room_number' => ['required', 'string', 'max:20', Rule::unique('rooms', 'room_number')->ignore($roomId)],
            'name' => ['required', 'string', 'max:150'],
            'price_per_night' => ['required', 'numeric', 'min:0'],
            'capacity' => ['required', 'integer', 'min:1', 'max:20'],
            'description' => ['nullable', 'string'],
            'main_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'status' => ['required', 'in:available,unavailable,maintenance'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['exists:facilities,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'main_image.mimes' => 'Foto kamar hanya boleh format JPG, JPEG, atau PNG.',
            'main_image.max' => 'Ukuran foto maksimal 2 MB.',
            'room_number.unique' => 'Nomor kamar sudah digunakan.',
        ];
    }
}