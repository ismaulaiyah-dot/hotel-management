<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdatePaymentStatusRequest;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with('booking.user', 'booking.room');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $payments = $query->latest()->paginate(10)->withQueryString();

        return view('admin.payments.index', compact('payments'));
    }

    public function update(UpdatePaymentStatusRequest $request, Payment $payment)
    {
        $payment->update([
            'status' => $request->status,
            'rejection_reason' => $request->status === 'rejected' ? $request->rejection_reason : null,
            'verified_at' => $request->status === 'verified' ? now() : null,
        ]);

        if ($request->status === 'verified') {
            $payment->booking->update(['status' => 'confirmed']);
        }

        return back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }
}