<?php

namespace App\Actions\Bookings;

use App\Models\Booking;
use App\Models\PsUnit;
use App\Enums\BookingStatus;
use App\Exceptions\BookingConflictException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Actions\Notifications\SendWhatsAppNotificationAction;

class CreateBookingAction
{
    public function execute(array $data): Booking
    {
        return DB::transaction(function () use ($data) {
            // Row lock: cegah race condition saat 2 request submit bersamaan
            // Ini WAJIB untuk mematuhi Hard Rule dari AGENTS.md
            $conflict = Booking::where('ps_unit_id', $data['ps_unit_id'])
                ->where('date', $data['date'])
                ->where('start_time', $data['start_time'])
                ->whereIn('status', [BookingStatus::PENDING_PAYMENT, BookingStatus::CONFIRMED])
                ->lockForUpdate()
                ->exists();

            if ($conflict) {
                throw new BookingConflictException('Slot ini baru saja dibooking orang lain. Silakan pilih jadwal lain.');
            }

            // Hitung total harga di backend (jangan percaya input user)
            $unit = PsUnit::findOrFail($data['ps_unit_id']);
            $totalPrice = $unit->price_per_hour * $data['duration_hours'];

            $booking = Booking::create([
                'ps_unit_id' => $data['ps_unit_id'],
                'customer_name' => $data['customer_name'],
                'customer_whatsapp' => $data['customer_whatsapp'],
                'date' => $data['date'],
                'start_time' => $data['start_time'],
                'duration_hours' => $data['duration_hours'],
                'total_price' => $totalPrice,
                'status' => BookingStatus::PENDING_PAYMENT,
                'notes' => $data['notes'] ?? null,
            ]);

            // Panggil action pengiriman WhatsApp (silently continue on error for now, as per rules)
            try {
                $waAction = app(SendWhatsAppNotificationAction::class);
                $waAction->execute($booking);
            } catch (\Exception $e) {
                Log::error('Failed to send WhatsApp notification for new booking: ' . $e->getMessage());
            }

            return $booking;
        });
    }
}
