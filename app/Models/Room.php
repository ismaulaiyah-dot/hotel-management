<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = [
        'room_type_id', 'room_number', 'name', 'price_per_night',
        'capacity', 'description', 'main_image', 'status',
    ];

    protected function casts(): array
    {
        return ['price_per_night' => 'decimal:2'];
    }

    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }

    public function facilities()
    {
        return $this->belongsToMany(Facility::class, 'room_facility');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // Cek apakah kamar tersedia di rentang tanggal tertentu
    public function isAvailable($checkIn, $checkOut, $excludeBookingId = null): bool
    {
        $query = $this->bookings()
            ->whereIn('status', ['pending', 'confirmed', 'check_in'])
            ->where(function ($q) use ($checkIn, $checkOut) {
                $q->whereBetween('check_in', [$checkIn, $checkOut])
                  ->orWhereBetween('check_out', [$checkIn, $checkOut])
                  ->orWhere(function ($q2) use ($checkIn, $checkOut) {
                      $q2->where('check_in', '<=', $checkIn)
                         ->where('check_out', '>=', $checkOut);
                  });
            });

        if ($excludeBookingId) {
            $query->where('id', '!=', $excludeBookingId);
        }

        return !$query->exists();
    }
}