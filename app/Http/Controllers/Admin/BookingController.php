<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with('user', 'room.roomType', 'payment');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('booking_code', 'like', "%{$request->search}%");
        }

        $bookings = $query->latest()->paginate(10)->withQueryString();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load('user', 'room.roomType', 'payment', 'details');
        return view('admin.bookings.show', compact('booking'));
    }

    public function confirm(Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return back()->with('error', 'Booking ini tidak dapat dikonfirmasi.');
        }

        $booking->update(['status' => 'confirmed']);
        return back()->with('success', 'Booking berhasil dikonfirmasi.');
    }

    public function checkIn(Booking $booking)
    {
        if ($booking->status !== 'confirmed') {
            return back()->with('error', 'Booking harus berstatus confirmed sebelum check-in.');
        }

        $booking->update(['status' => 'check_in']);
        $booking->room->update(['status' => 'unavailable']);

        return back()->with('success', 'Check-in berhasil diproses.');
    }

    public function checkOut(Booking $booking)
    {
        if ($booking->status !== 'check_in') {
            return back()->with('error', 'Booking harus berstatus check-in sebelum check-out.');
        }

        $booking->update(['status' => 'check_out']);
        $booking->room->update(['status' => 'available']);

        return back()->with('success', 'Check-out berhasil diproses.');
    }

    public function cancel(Booking $booking)
    {
        if (in_array($booking->status, ['check_out', 'cancelled'])) {
            return back()->with('error', 'Booking ini tidak dapat dibatalkan.');
        }

        $booking->update(['status' => 'cancelled']);

        if ($booking->room->status === 'unavailable') {
            $booking->room->update(['status' => 'available']);
        }

        return back()->with('success', 'Booking berhasil dibatalkan.');
    }
}