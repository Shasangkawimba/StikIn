<?php

namespace App\Actions\Bookings;

use App\Enums\BookingStatus;
use App\Models\Booking;
use Exception;

class ConfirmBookingAction
{
    public function execute(Booking $booking): Booking
    {
        // Validasi urutan status (Hanya PENDING_PAYMENT yang bisa dikonfirmasi)
        if ($booking->status !== BookingStatus::PENDING_PAYMENT) {
            throw new Exception('Hanya booking dengan status Pending Payment yang dapat dikonfirmasi.');
        }

        $booking->update([
            'status' => BookingStatus::CONFIRMED,
        ]);

        return $booking;
    }
}
