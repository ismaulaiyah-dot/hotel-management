<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaymentRequest;
use App\Models\Booking;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function store(StorePaymentRequest $request, Booking $booking)
    {
        $this->authorize('uploadPayment', $booking);

        $path = $request->file('proof_image')->store('payments', 'public');

        $booking->payment()->updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'proof_image' => $path,
                'amount' => $booking->total_price,
                'bank_name' => $request->bank_name,
                'status' => 'pending',
                'paid_at' => now(),
            ]
        );

        return back()->with('success', 'Bukti pembayaran berhasil diupload. Menunggu verifikasi admin.');
    }
}