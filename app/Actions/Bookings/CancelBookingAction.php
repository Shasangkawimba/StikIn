<?php

namespace App\Actions\Bookings;

use App\Enums\BookingStatus;
use App\Models\Booking;
use Exception;

class CancelBookingAction
{
    public function execute(Booking $booking): Booking
    {
        // Validasi urutan status (Hanya PENDING_PAYMENT atau CONFIRMED yang bisa dibatalkan)
        if (! in_array($booking->status, [BookingStatus::PENDING_PAYMENT, BookingStatus::CONFIRMED])) {
            throw new Exception('Booking yang sudah selesai atau batal tidak dapat dibatalkan lagi.');
        }

        $booking->update([
            'status' => BookingStatus::CANCELLED,
        ]);

        return $booking;
    }
}
