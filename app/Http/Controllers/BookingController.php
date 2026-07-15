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
