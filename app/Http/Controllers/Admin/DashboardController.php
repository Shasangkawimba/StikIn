<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\PsUnit;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBookings = Booking::count();
        $activeUnits = PsUnit::where('is_active', true)->count();
        $pendingBookings = Booking::where('status', 'PENDING_PAYMENT')->count();
        
        return view('admin.dashboard', compact('totalBookings', 'activeUnits', 'pendingBookings'));
    }
}
