<?php

namespace App\Actions\Bookings;

use App\Actions\Notifications\SendWhatsAppNotificationAction;
use App\Enums\BookingStatus;
use App\Exceptions\BookingConflictException;
use App\Models\Booking;
use App\Models\PsUnit;
use Carbon\Carbon;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class CreateBookingAction
{
    public function execute(array $data): Booking
    {
        $unit = PsUnit::findOrFail($data['ps_unit_id']);

        if (! $unit->is_active) {
            throw ValidationException::withMessages([
                'ps_unit_id' => 'Unit ini sedang tidak tersedia untuk booking.',
            ]);
        }

        $date = Carbon::parse($data['date'])->toDateString();
        $start = Carbon::parse($date.' '.$data['start_time']);
        $end = $start->copy()->addHours((int) $data['duration_hours']);

        try {
            return DB::transaction(function () use ($data, $unit, $date, $start, $end) {
                // Row lock + cek rentang jam, bukan cuma start_time yang sama persis.
                $activeBookings = Booking::where('ps_unit_id', $unit->id)
                    ->whereDate('date', $date)
                    ->whereIn('status', [BookingStatus::PENDING_PAYMENT, BookingStatus::CONFIRMED])
                    ->lockForUpdate()
                    ->get();

                $hasConflict = $activeBookings->contains(function (Booking $booking) use ($date, $start, $end) {
                    $bookingStart = Carbon::parse($date.' '.$booking->start_time);
                    $bookingEnd = $bookingStart->copy()->addHours($booking->duration_hours);

                    return $start->lt($bookingEnd) && $end->gt($bookingStart);
                });

                if ($hasConflict) {
                    throw new BookingConflictException('Slot ini baru saja dibooking orang lain. Silakan pilih jadwal lain.');
                }

                // Hitung total harga di backend (jangan percaya input user)
                $totalPrice = $unit->price_per_hour * $data['duration_hours'];

                $booking = Booking::create([
                    'ps_unit_id' => $unit->id,
                    'customer_name' => $data['customer_name'],
                    'customer_whatsapp' => $data['customer_whatsapp'],
                    'date' => $date,
                    'start_time' => $start->format('H:i'),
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
                    Log::error('Failed to send WhatsApp notification for new booking: '.$e->getMessage());
                }

                return $booking;
            });
        } catch (UniqueConstraintViolationException $e) {
            // Jaring pengaman DB (race condition / format tanggal beda): jadikan error konflik yang ramah.
            throw new BookingConflictException('Slot ini baru saja dibooking orang lain. Silakan pilih jadwal lain.');
        }
    }
}
