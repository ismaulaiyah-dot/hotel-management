<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        return $user->isAdmin() || $user->id === $booking->user_id;
    }

    public function update(User $user, Booking $booking): bool
    {
        // User hanya bisa update booking miliknya sendiri, selama masih pending
        return $user->id === $booking->user_id && $booking->status === 'pending';
    }

    public function delete(User $user, Booking $booking): bool
    {
        return $user->isAdmin() || ($user->id === $booking->user_id && $booking->status === 'pending');
    }

    public function uploadPayment(User $user, Booking $booking): bool
    {
        return $user->id === $booking->user_id
            && in_array($booking->status, ['pending', 'confirmed']);
    }
}