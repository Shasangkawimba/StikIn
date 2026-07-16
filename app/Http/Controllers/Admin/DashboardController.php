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
        $todayBookings = Booking::whereDate('created_at', today())->count();
        $activeUnits = PsUnit::where('is_active', true)->count();
        $pendingCount = Booking::where('status', 'PENDING_PAYMENT')->count();
        $recentBookings = Booking::with('psUnit')->latest()->take(5)->get();
        
        return view('admin.dashboard', compact('todayBookings', 'activeUnits', 'pendingCount', 'recentBookings'));
    }
}
