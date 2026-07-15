@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Halo, Admin! 👋</h1>
    <p class="text-sm font-medium text-slate-500 mt-1">Berikut ringkasan bisnis rental PlayStation Anda hari ini.</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 mb-8">
    <!-- Card 1 -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col">
        <div class="w-10 h-10 rounded-xl bg-slate-50 text-slate-600 flex items-center justify-center mb-4 border border-slate-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
        </div>
        <p class="text-xs font-bold text-slate-400 mb-1 uppercase tracking-wider">Total Booking</p>
        <p class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $totalBookings }}</p>
    </div>
    
    <!-- Card 2 (Accent) -->
    <div class="bg-blue-600 rounded-2xl p-6 text-white relative overflow-hidden shadow-lg shadow-blue-600/20 flex flex-col group hover:-translate-y-1 transition-transform duration-300">
        <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full blur-2xl -mt-10 -mr-10 pointer-events-none"></div>
        <div class="w-10 h-10 rounded-xl bg-white/20 text-white flex items-center justify-center mb-4 backdrop-blur-sm shadow-inner shadow-white/20">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <p class="text-xs font-bold text-blue-200 mb-1 uppercase tracking-wider relative z-10">Menunggu Konfirmasi</p>
        <p class="text-3xl font-extrabold tracking-tight relative z-10">{{ $pendingBookings }}</p>
        <a href="{{ route('admin.bookings.index') }}" class="absolute bottom-6 right-6 text-xs font-bold bg-white text-blue-700 hover:bg-blue-50 px-3 py-1.5 rounded-lg transition-colors inline-flex items-center shadow-sm z-10">
            Review <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
        </a>
    </div>

    <!-- Card 3 -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col">
        <div class="w-10 h-10 rounded-xl bg-green-50 border border-green-100 text-green-600 flex items-center justify-center mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
        </div>
        <p class="text-xs font-bold text-slate-400 mb-1 uppercase tracking-wider">Unit Aktif</p>
        <p class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $activeUnits }}</p>
    </div>
</div>
@endsection
