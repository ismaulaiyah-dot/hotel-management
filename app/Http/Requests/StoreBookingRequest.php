<?php

namespace App\Http\Requests;

use App\Models\Room;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'room_id' => ['required', 'exists:rooms,id'],
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'guests' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'check_out.after' => 'Tanggal check-out harus lebih besar dari tanggal check-in.',
            'check_in.after_or_equal' => 'Tanggal check-in tidak boleh sebelum hari ini.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            $room = Room::find($this->room_id);

            if (!$room) {
                return;
            }

            if ($room->status !== 'available') {
                $validator->errors()->add('room_id', 'Kamar ini sedang tidak tersedia.');
                return;
            }

            if ($this->guests > $room->capacity) {
                $validator->errors()->add('guests', "Jumlah tamu melebihi kapasitas kamar ({$room->capacity} orang).");
            }

            if (!$room->isAvailable($this->check_in, $this->check_out)) {
                $validator->errors()->add('room_id', 'Kamar sudah dipesan pada tanggal yang dipilih. Silakan pilih tanggal lain.');
            }
        });
    }
}