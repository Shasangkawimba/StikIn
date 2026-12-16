<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Bookings\CancelBookingAction;
use App\Actions\Bookings\CompleteBookingAction;
use App\Actions\Bookings\ConfirmBookingAction;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with('psUnit')->orderBy('date', 'desc')->orderBy('start_time', 'desc');

        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $bookings = $query->paginate(15);
        $currentStatus = $request->status ?? 'all';

        return view('admin.bookings.index', compact('bookings', 'currentStatus'));
    }

    public function confirm(Booking $booking, ConfirmBookingAction $action)
    {
        try {
            $action->execute($booking);

            return back()->with('success', 'Booking berhasil dikonfirmasi.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function cancel(Booking $booking, CancelBookingAction $action)
    {
        try {
            $action->execute($booking);

            return back()->with('success', 'Booking berhasil dibatalkan.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function complete(Booking $booking, CompleteBookingAction $action)
    {
        try {
            $action->execute($booking);

            return back()->with('success', 'Booking ditandai selesai.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
