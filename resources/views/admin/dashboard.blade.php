@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl sm:text-3xl font-bold text-[#111c2d] tracking-tight">Summary</h1>
    <p class="text-[#585f67] mt-1 font-medium">Ringkasan performa rental PlayStation hari ini.</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
    
    <!-- Stat 1: Pending -->
    <div class="bg-white rounded-[24px] p-6 border border-[#c2c6d6]/40 shadow-[0_4px_20px_rgba(30,41,59,0.03)] relative overflow-hidden group">
        <div class="absolute inset-0 bg-gradient-to-br from-[#0058be]/5 to-transparent pointer-events-none"></div>
        <div class="relative z-10 flex items-center justify-between mb-4">
            <h3 class="text-[13px] font-bold text-[#585f67] uppercase tracking-widest font-inter">Perlu Konfirmasi</h3>
            <div class="w-10 h-10 rounded-xl bg-[#0058be]/10 text-[#0058be] flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        <div class="relative z-10">
            <p class="text-4xl font-extrabold text-[#111c2d] tracking-tight">{{ $pendingCount }}</p>
            <p class="text-xs font-semibold text-[#0058be] mt-2 font-inter">Booking menunggu dicek</p>
        </div>
        @if($pendingCount > 0)
            <a href="{{ route('admin.bookings.index') }}?status=PENDING_PAYMENT" class="absolute inset-0 z-20"></a>
        @endif
    </div>

    <!-- Stat 2: Total Hari Ini -->
    <div class="bg-white rounded-[24px] p-6 border border-[#c2c6d6]/40 shadow-[0_4px_20px_rgba(30,41,59,0.03)] flex flex-col justify-between">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-[13px] font-bold text-[#585f67] uppercase tracking-widest font-inter">Total Hari Ini</h3>
            <div class="w-10 h-10 rounded-xl bg-[#f0f3ff] text-[#0058be] flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
        </div>
        <div>
            <p class="text-4xl font-extrabold text-[#111c2d] tracking-tight">{{ $todayBookings }}</p>
            <p class="text-xs font-semibold text-[#585f67] mt-2 font-inter">Booking masuk</p>
        </div>
    </div>

    <!-- Stat 3: Unit Aktif -->
    <div class="bg-white rounded-[24px] p-6 border border-[#c2c6d6]/40 shadow-[0_4px_20px_rgba(30,41,59,0.03)] flex flex-col justify-between">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-[13px] font-bold text-[#585f67] uppercase tracking-widest font-inter">Unit Aktif</h3>
            <div class="w-10 h-10 rounded-xl bg-[#f0f3ff] text-[#0058be] flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.347a1.125 1.125 0 010 1.972l-11.54 6.347a1.125 1.125 0 01-1.667-.986V5.653z"/></svg>
            </div>
        </div>
        <div>
            <p class="text-4xl font-extrabold text-[#111c2d] tracking-tight">{{ $activeUnits }}</p>
            <p class="text-xs font-semibold text-[#585f67] mt-2 font-inter">Konsol tersedia</p>
        </div>
    </div>
</div>

<div class="bg-white rounded-[24px] border border-[#c2c6d6]/40 shadow-[0_4px_20px_rgba(30,41,59,0.03)] overflow-hidden">
    <div class="p-6 sm:p-8 border-b border-[#c2c6d6]/40 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-[#111c2d]">Booking Terbaru</h2>
            <p class="text-sm text-[#585f67] font-medium mt-1">Daftar transaksi terbaru hari ini.</p>
        </div>
        <a href="{{ route('admin.bookings.index') }}" class="inline-flex items-center justify-center py-2 px-4 bg-white border border-[#c2c6d6] text-[#111c2d] text-sm font-bold rounded-lg hover:bg-[#f0f3ff] hover:text-[#0058be] hover:border-[#0058be] transition-all shadow-sm font-inter">
            Lihat Semua
        </a>
    </div>
    
    <!-- Desktop Table -->
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#f9f9ff] border-b border-[#c2c6d6]/40 text-[11px] uppercase tracking-widest font-bold text-[#585f67] font-inter">
                    <th class="py-4 px-6 font-bold whitespace-nowrap">ID / Waktu</th>
                    <th class="py-4 px-6 font-bold whitespace-nowrap">Pelanggan</th>
                    <th class="py-4 px-6 font-bold whitespace-nowrap">Unit & Jadwal</th>
                    <th class="py-4 px-6 font-bold whitespace-nowrap text-right">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#c2c6d6]/40">
                @forelse($recentBookings as $booking)
                <tr class="hover:bg-[#f0f3ff]/50 transition-colors group">
                    <td class="py-4 px-6 whitespace-nowrap">
                        <p class="font-bold text-[#111c2d] font-inter">#{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</p>
                        <p class="text-xs text-[#585f67] mt-0.5 font-medium">{{ $booking->created_at->diffForHumans() }}</p>
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap">
                        <p class="font-bold text-[#111c2d]">{{ $booking->customer_name }}</p>
                        <p class="text-xs text-[#585f67] font-inter mt-0.5">{{ $booking->customer_whatsapp }}</p>
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap">
                        <p class="font-bold text-[#111c2d]">{{ $booking->psUnit->name }} <span class="text-[#585f67] font-normal text-xs ml-1">({{ $booking->duration_hours }} Jam)</span></p>
                        <p class="text-xs font-semibold text-[#0058be] mt-0.5 font-inter">
                            {{ \Carbon\Carbon::parse($booking->date)->format('d/m') }}, {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}
                        </p>
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap text-right">
                        <x-status-badge :status="$booking->status" />
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-12 px-6 text-center text-[#585f67]">
                        <svg class="w-12 h-12 mx-auto text-[#c2c6d6] mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                        <p class="font-medium text-sm">Belum ada booking hari ini.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Cards -->
    <div class="md:hidden divide-y divide-[#c2c6d6]/40">
        @forelse($recentBookings as $booking)
        <div class="p-5 hover:bg-[#f0f3ff]/50 transition-colors">
            <div class="flex items-center justify-between mb-3">
                <p class="font-bold text-[#111c2d] font-inter">#{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</p>
                <x-status-badge :status="$booking->status" />
            </div>
            
            <div class="bg-[#f9f9ff] rounded-xl p-3 mb-3 border border-[#c2c6d6]/30">
                <p class="text-xs text-[#585f67] mb-1 font-medium">Pelanggan</p>
                <p class="font-bold text-[#111c2d] text-sm">{{ $booking->customer_name }}</p>
                <p class="text-xs text-[#585f67] font-inter mt-0.5">{{ $booking->customer_whatsapp }}</p>
            </div>

            <div class="flex items-end justify-between">
                <div>
                    <p class="font-bold text-[#111c2d] text-sm">{{ $booking->psUnit->name }} <span class="text-[#585f67] font-normal text-xs ml-1">({{ $booking->duration_hours }} Jam)</span></p>
                    <p class="text-xs font-semibold text-[#0058be] mt-0.5 font-inter">
                        {{ \Carbon\Carbon::parse($booking->date)->format('d/m') }}, {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}
                    </p>
                </div>
                <p class="text-xs text-[#585f67] font-medium">{{ $booking->created_at->diffForHumans() }}</p>
            </div>
        </div>
        @empty
        <div class="py-12 px-6 text-center text-[#585f67]">
            <svg class="w-12 h-12 mx-auto text-[#c2c6d6] mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
            <p class="font-medium text-sm">Belum ada booking hari ini.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
