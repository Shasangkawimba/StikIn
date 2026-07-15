@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto mt-4 sm:mt-8 mb-12">
    <!-- Success Header -->
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-green-500 text-white mb-4 sm:mb-6 shadow-md shadow-green-500/20">
            <svg class="w-8 h-8 sm:w-10 sm:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
        </div>
        <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight mb-2 sm:mb-3">Booking Berhasil!</h1>
        <p class="text-sm sm:text-base text-slate-500 font-medium px-4">Tinggal satu langkah lagi, selesaikan pembayaran untuk mengunci jadwalmu.</p>
    </div>

    <!-- Ticket Card -->
    <div class="bg-white rounded-[1.5rem] sm:rounded-[2rem] shadow-sm border border-slate-200 overflow-hidden">
        
        <!-- Ticket Header -->
        <div class="bg-slate-50 p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200 border-dashed">
            <div>
                <p class="text-xs font-bold tracking-wider text-slate-400 uppercase mb-1">ID Booking</p>
                <p class="text-base sm:text-lg font-mono font-bold text-slate-900">#STK-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</p>
            </div>
            <div>
                <p class="text-xs font-bold tracking-wider text-slate-400 uppercase mb-1">Status</p>
                <x-status-badge :status="$booking->status->value" />
            </div>
        </div>

        <!-- Ticket Body -->
        <div class="p-6 sm:p-8 space-y-6">
            <div class="grid grid-cols-2 gap-y-6 gap-x-4">
                <div>
                    <span class="block text-xs sm:text-sm font-semibold text-slate-500 mb-1">Unit</span>
                    <span class="block font-bold text-slate-900 text-base sm:text-lg">{{ $booking->psUnit->name }}</span>
                </div>
                <div>
                    <span class="block text-xs sm:text-sm font-semibold text-slate-500 mb-1">Durasi</span>
                    <span class="block font-bold text-slate-900 text-base sm:text-lg">{{ $booking->duration_hours }} Jam</span>
                </div>
                
                <div class="col-span-2 bg-blue-50/50 rounded-xl p-4 flex items-center border border-blue-100/50">
                    <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-4 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <span class="block text-xs font-bold uppercase tracking-wider text-blue-600 mb-0.5">Jadwal Bermain</span>
                        <span class="block font-bold text-slate-900 text-sm sm:text-base">{{ \Carbon\Carbon::parse($booking->date)->translatedFormat('l, d M Y') }} &middot; {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}</span>
                    </div>
                </div>

                <div class="col-span-2 pt-6 border-t border-slate-100 flex flex-col sm:flex-row sm:justify-between sm:items-end gap-2">
                    <div>
                        <span class="block text-sm font-semibold text-slate-500 mb-0.5">Total Tagihan</span>
                        <span class="block text-xs font-medium text-slate-400">Harga x {{ $booking->duration_hours }} jam</span>
                    </div>
                    <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Payment Instructions -->
        <div class="bg-slate-900 p-6 sm:p-8 text-white">
            <h3 class="font-bold text-base sm:text-lg mb-2 flex items-center">
                <svg class="w-5 h-5 mr-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                Instruksi Pembayaran
            </h3>
            <p class="text-slate-400 text-xs sm:text-sm mb-5 font-medium leading-relaxed">Transfer sesuai nominal di atas ke rekening BCA kami. Jadwal akan dikonfirmasi otomatis setelah admin memverifikasi mutasi.</p>
            
            <div class="bg-white/10 rounded-xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border border-white/10">
                <div>
                    <p class="text-xs font-bold tracking-wider text-slate-400 uppercase mb-1.5">Bank BCA</p>
                    <p class="font-mono text-xl sm:text-2xl font-bold tracking-widest text-white">123456789</p>
                    <p class="text-xs sm:text-sm font-medium text-slate-400 mt-1">a.n. StikIn Rental</p>
                </div>
                <button class="w-full sm:w-auto px-4 py-2.5 rounded-lg bg-white text-slate-900 hover:bg-slate-100 font-bold text-sm flex items-center justify-center transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    Salin Rekening
                </button>
            </div>
        </div>
    </div>
    
    <div class="text-center mt-8">
        <a href="/" class="text-slate-500 font-bold hover:text-slate-900 transition-colors text-sm">Kembali ke Beranda</a>
    </div>
</div>
@endsection
