<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = auth()->user()->bookings()
            ->with('room.roomType', 'payment')
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    public function create(Room $room)
    {
        if ($room->status !== 'available') {
            return back()->with('error', 'Kamar ini sedang tidak tersedia.');
        }

        return view('bookings.create', compact('room'));
    }

    public function store(StoreBookingRequest $request)
    {
        $validated = $request->validated();

        $room = Room::findOrFail($validated['room_id']);
        $checkIn = Carbon::parse($validated['check_in']);
        $checkOut = Carbon::parse($validated['check_out']);
        $nights = $checkIn->diffInDays($checkOut);
        $totalPrice = $nights * $room->price_per_night;

        $booking = DB::transaction(function () use ($validated, $room, $checkIn, $checkOut, $nights, $totalPrice) {
            $booking = Booking::create([
                'booking_code' => Booking::generateCode(),
                'user_id' => auth()->id(),
                'room_id' => $room->id,
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'nights' => $nights,
                'guests' => $validated['guests'],
                'notes' => $validated['notes'] ?? null,
                'total_price' => $totalPrice,
                'status' => 'pending',
            ]);

            BookingDetail::create([
                'booking_id' => $booking->id,
                'item_name' => "Sewa {$room->name} ({$nights} malam)",
                'quantity' => $nights,
                'price' => $room->price_per_night,
                'subtotal' => $totalPrice,
            ]);

            return $booking;
        });

        return redirect()->route('bookings.show', $booking)
            ->with('success', 'Booking berhasil dibuat! Silakan upload bukti pembayaran.');
    }

    public function show(Booking $booking)
    {
        $this->authorize('view', $booking);

        $booking->load('room.roomType', 'payment', 'details');

        return view('bookings.show', compact('booking'));
    }

    public function cancel(Booking $booking)
    {
        $this->authorize('delete', $booking);

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Booking berhasil dibatalkan.');
    }
}