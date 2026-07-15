<?php

namespace App\Actions\Bookings;

use App\Models\Booking;
use App\Enums\BookingStatus;
use Exception;

class CompleteBookingAction
{
    public function execute(Booking $booking): Booking
    {
        // Validasi urutan status (Hanya CONFIRMED yang bisa diselesaikan)
        if ($booking->status !== BookingStatus::CONFIRMED) {
            throw new Exception("Hanya booking yang sudah dikonfirmasi yang dapat ditandai selesai.");
        }

        $booking->update([
            'status' => BookingStatus::COMPLETED
        ]);

        return $booking;
    }
}
