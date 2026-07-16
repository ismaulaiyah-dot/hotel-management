<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingDetail extends Model
{
    protected $fillable = ['booking_id', 'item_name', 'quantity', 'price', 'subtotal'];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}