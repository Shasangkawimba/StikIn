@extends('layouts.app')
@section('title', 'Kelola Booking')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Data Booking</h1>
        <p class="text-sm font-medium text-slate-500 mt-1">Kelola jadwal dan konfirmasi pembayaran pelanggan.</p>
    </div>
    
    <form action="{{ route('admin.bookings.index') }}" method="GET" class="flex items-center gap-2">
        <select name="status" onchange="this.form.submit()" class="px-4 py-2.5 rounded-xl bg-white border-2 border-slate-200 font-bold text-slate-700 text-sm outline-none focus:border-blue-500 brutal-shadow cursor-pointer">
            <option value="all" {{ $currentStatus === 'all' ? 'selected' : '' }}>Semua Status</option>
            <option value="PENDING_PAYMENT" {{ $currentStatus === 'PENDING_PAYMENT' ? 'selected' : '' }}>Pending Payment</option>
            <option value="CONFIRMED" {{ $currentStatus === 'CONFIRMED' ? 'selected' : '' }}>Confirmed</option>
            <option value="COMPLETED" {{ $currentStatus === 'COMPLETED' ? 'selected' : '' }}>Completed</option>
            <option value="CANCELLED" {{ $currentStatus === 'CANCELLED' ? 'selected' : '' }}>Cancelled</option>
        </select>
    </form>
</div>

@if(session('success'))
<div class="mb-6 bg-green-50 border-2 border-green-200 rounded-xl p-4 flex items-center">
    <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
    <p class="text-sm font-bold text-green-700">{{ session('success') }}</p>
</div>
@endif

@if(session('error'))
<div class="mb-6 bg-red-50 border-2 border-red-200 rounded-xl p-4 flex items-center">
    <svg class="w-5 h-5 text-red-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
    <p class="text-sm font-bold text-red-700">{{ session('error') }}</p>
</div>
@endif

<!-- Desktop Table View -->
<div class="hidden md:block bg-white rounded-2xl border-2 border-slate-100 brutal-shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-xs font-bold uppercase tracking-wider">
                    <th class="px-6 py-4 whitespace-nowrap">Pelanggan</th>
                    <th class="px-6 py-4 whitespace-nowrap">Unit & Waktu</th>
                    <th class="px-6 py-4 whitespace-nowrap">Tagihan</th>
                    <th class="px-6 py-4 whitespace-nowrap">Status</th>
                    <th class="px-6 py-4 text-right whitespace-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @foreach($bookings as $booking)
                <tr class="hover:bg-slate-50/80 transition-colors group">
                    <td class="px-6 py-5 whitespace-nowrap">
                        <div class="font-bold text-slate-900 text-base">{{ $booking->customer_name }}</div>
                        <div class="text-slate-500 font-medium mt-0.5 flex items-center">
                            <svg class="w-3.5 h-3.5 mr-1.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            {{ $booking->customer_whatsapp }}
                        </div>
                    </td>
                    <td class="px-6 py-5 whitespace-nowrap">
                        <div class="font-bold text-slate-900 text-base">{{ $booking->psUnit->name }}</div>
                        <div class="text-slate-500 font-medium mt-0.5 flex items-center">
                            <svg class="w-4 h-4 mr-1.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            {{ \Carbon\Carbon::parse($booking->date)->format('d M') }}, {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}
                            <span class="text-slate-300 mx-2">|</span> 
                            <svg class="w-4 h-4 mr-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            {{ $booking->duration_hours }} Jam
                        </div>
                    </td>
                    <td class="px-6 py-5 font-extrabold text-slate-900 text-base whitespace-nowrap">
                        Rp{{ number_format($booking->total_price, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-5 whitespace-nowrap">
                        <x-status-badge :status="$booking->status->value" />
                    </td>
                    <td class="px-6 py-5 text-right space-x-2 whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity">
                        @if($booking->status->value === 'PENDING_PAYMENT')
                            <div class="inline-flex gap-2">
                                <form action="{{ route('admin.bookings.confirm', $booking) }}" method="POST">
                                    @csrf
                                    <button class="text-green-700 font-bold hover:bg-green-100 bg-green-50 px-4 py-2 rounded-xl transition-colors border border-green-200 shadow-sm">Konfirmasi</button>
                                </form>
                                <form action="{{ route('admin.bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan booking ini?');">
                                    @csrf
                                    <button class="text-red-700 font-bold hover:bg-red-100 bg-red-50 px-4 py-2 rounded-xl transition-colors border border-red-200 shadow-sm">Batal</button>
                                </form>
                            </div>
                        @elseif($booking->status->value === 'CONFIRMED')
                            <form action="{{ route('admin.bookings.complete', $booking) }}" method="POST" class="inline-block">
                                @csrf
                                <button class="text-blue-700 font-bold hover:bg-blue-100 bg-blue-50 px-4 py-2 rounded-xl transition-colors border border-blue-200 shadow-sm">Selesai</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Mobile Card View -->
<div class="md:hidden space-y-4">
    @foreach($bookings as $booking)
    <div class="bg-white rounded-2xl border-2 border-slate-100 brutal-shadow p-5 space-y-4">
        <div class="flex justify-between items-start">
            <div>
                <h3 class="font-bold text-slate-900 text-lg">{{ $booking->customer_name }}</h3>
                <p class="text-slate-500 font-medium text-sm mt-0.5 flex items-center">
                    <svg class="w-3.5 h-3.5 mr-1.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    {{ $booking->customer_whatsapp }}
                </p>
            </div>
            <x-status-badge :status="$booking->status->value" />
        </div>
        
        <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
            <p class="font-bold text-slate-900">{{ $booking->psUnit->name }}</p>
            <div class="text-slate-500 font-medium text-sm mt-1 space-y-1">
                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    {{ \Carbon\Carbon::parse($booking->date)->format('d M Y') }}, {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}
                </div>
                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ $booking->duration_hours }} Jam
                </div>
            </div>
            <p class="font-extrabold text-slate-900 mt-3 pt-3 border-t border-slate-200 border-dashed text-lg">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</p>
        </div>
        
        @if(in_array($booking->status->value, ['PENDING_PAYMENT', 'CONFIRMED']))
        <div class="flex gap-2 pt-1">
            @if($booking->status->value === 'PENDING_PAYMENT')
                <form action="{{ route('admin.bookings.confirm', $booking) }}" method="POST" class="flex-1">
                    @csrf
                    <button class="w-full text-green-700 font-bold bg-green-50 py-3 rounded-xl border border-green-200 shadow-sm active:bg-green-100">Konfirmasi</button>
                </form>
                <form action="{{ route('admin.bookings.cancel', $booking) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin membatalkan?');">
                    @csrf
                    <button class="w-full text-red-700 font-bold bg-red-50 py-3 rounded-xl border border-red-200 shadow-sm active:bg-red-100">Batal</button>
                </form>
            @elseif($booking->status->value === 'CONFIRMED')
                <form action="{{ route('admin.bookings.complete', $booking) }}" method="POST" class="w-full">
                    @csrf
                    <button class="w-full text-blue-700 font-bold bg-blue-50 py-3 rounded-xl border border-blue-200 shadow-sm active:bg-blue-100">Selesai</button>
                </form>
            @endif
        </div>
        @endif
    </div>
    @endforeach
</div>
@endsection
