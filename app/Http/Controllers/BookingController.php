<?php

namespace App\Http\Controllers;

use App\Models\PsUnit;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Http\Requests\StoreBookingRequest;
use App\Actions\Bookings\CreateBookingAction;
use App\Exceptions\BookingConflictException;

class BookingController extends Controller
{
    public function units()
    {
        $units = PsUnit::where('is_active', true)->get();
        return view('booking.units', compact('units'));
    }

    public function schedule(PsUnit $unit)
    {
        return view('booking.schedule', compact('unit'));
    }

    public function apiAvailability(Request $request, PsUnit $unit)
    {
        $date = $request->query('date');
        if (!$date) {
            return response()->json(['error' => 'Date is required'], 400);
        }

        // Get all active bookings for this unit on this date
        $bookings = Booking::where('ps_unit_id', $unit->id)
            ->whereDate('date', $date)
            ->whereIn('status', [\App\Enums\BookingStatus::PENDING_PAYMENT, \App\Enums\BookingStatus::CONFIRMED])
            ->get();

        $bookedHours = [];
        foreach ($bookings as $booking) {
            $startHour = (int) date('H', strtotime($booking->start_time));
            for ($i = 0; $i < $booking->duration_hours; $i++) {
                $bookedHours[] = sprintf('%02d:00', $startHour + $i);
            }
        }

        return response()->json([
            'booked_hours' => array_unique($bookedHours)
        ]);
    }

    public function form(PsUnit $unit)
    {
        return view('booking.form', compact('unit'));
    }

    public function store(StoreBookingRequest $request, PsUnit $unit, CreateBookingAction $action)
    {
        try {
            $data = $request->validated();
            // Validate that the unit in the URL matches the unit in the form payload, or just force it:
            $data['ps_unit_id'] = $unit->id;

            $booking = $action->execute($data);

            return redirect()->route('booking.summary', $booking);

        } catch (BookingConflictException $e) {
            return back()->withInput()->withErrors([
                'conflict' => $e->getMessage()
            ]);
        }
    }

    public function summary(Booking $booking)
    {
        return view('booking.summary', compact('booking'));
    }
}
