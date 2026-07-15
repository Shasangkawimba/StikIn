<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingManagementController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('psUnit')->orderBy('date', 'desc')->orderBy('start_time', 'desc')->get();
        return view('admin.bookings.index', compact('bookings'));
    }
}
