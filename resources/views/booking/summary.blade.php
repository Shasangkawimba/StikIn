@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto mt-4 sm:mt-8 mb-12">
    <!-- Success Header -->
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-green-100 text-green-500 mb-4 sm:mb-6 brutal-shadow">
            <svg class="w-8 h-8 sm:w-10 sm:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
        </div>
        <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-[#1E293B] tracking-tight mb-2 sm:mb-3">Booking Berhasil!</h1>
        <p class="text-sm sm:text-base text-slate-500 font-medium px-4">Tinggal satu langkah lagi, selesaikan pembayaran untuk mengunci jadwalmu.</p>
    </div>

    <!-- Ticket Card -->
    <div class="bg-white rounded-[24px] border-2 border-slate-100 overflow-hidden brutal-shadow relative">
        
        <!-- Ticket cutouts on the side -->
        <div class="absolute left-[-16px] top-[140px] w-8 h-8 bg-[#F8FAFC] rounded-full border-r-2 border-slate-100 z-10"></div>
        <div class="absolute right-[-16px] top-[140px] w-8 h-8 bg-[#F8FAFC] rounded-full border-l-2 border-slate-100 z-10"></div>

        <!-- Ticket Header -->
        <div class="bg-blue-50/50 p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b-[3px] border-dashed border-slate-200">
            <div>
                <p class="text-[11px] font-extrabold tracking-widest text-slate-400 uppercase mb-1">ID Booking</p>
                <p class="text-base sm:text-lg font-mono font-extrabold text-[#1E293B]">#STK-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</p>
            </div>
            <div>
                <p class="text-[11px] font-extrabold tracking-widest text-slate-400 uppercase mb-1 sm:text-right">Status</p>
                <div class="inline-flex px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-extrabold uppercase tracking-wide">
                    {{ str_replace('_', ' ', $booking->status->value) }}
                </div>
            </div>
        </div>

        <!-- Ticket Body -->
        <div class="p-6 sm:p-8 space-y-6">
            <div class="grid grid-cols-2 gap-y-6 gap-x-4">
                <div>
                    <span class="block text-xs sm:text-sm font-extrabold text-slate-400 uppercase tracking-wide mb-1">Unit</span>
                    <span class="block font-extrabold text-[#1E293B] text-base sm:text-lg">{{ $booking->psUnit->name }}</span>
                </div>
                <div>
                    <span class="block text-xs sm:text-sm font-extrabold text-slate-400 uppercase tracking-wide mb-1">Durasi</span>
                    <span class="block font-extrabold text-[#1E293B] text-base sm:text-lg">{{ $booking->duration_hours }} Jam</span>
                </div>
                
                <div class="col-span-2 bg-blue-50 rounded-2xl p-4 sm:p-5 flex items-center border-2 border-blue-100">
                    <div class="w-12 h-12 rounded-xl bg-white text-blue-600 flex items-center justify-center mr-4 shrink-0 brutal-shadow">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <span class="block text-[11px] font-extrabold uppercase tracking-widest text-blue-500 mb-1">Jadwal Bermain</span>
                        <span class="block font-extrabold text-blue-900 text-sm sm:text-base">{{ \Carbon\Carbon::parse($booking->date)->translatedFormat('l, d M Y') }} &middot; {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}</span>
                    </div>
                </div>

                <div class="col-span-2 pt-6 border-t-2 border-slate-100 flex flex-col sm:flex-row sm:justify-between sm:items-end gap-2">
                    <div>
                        <span class="block text-sm font-extrabold text-slate-400 mb-1 uppercase tracking-wide">Total Tagihan</span>
                        <span class="block text-xs font-bold text-slate-400">Harga x {{ $booking->duration_hours }} jam</span>
                    </div>
                    <span class="text-2xl sm:text-4xl font-extrabold text-[#1E293B] tracking-tight">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Payment Instructions -->
        <div class="bg-[#1E293B] p-6 sm:p-8 text-white">
            <h3 class="font-extrabold text-lg mb-2 flex items-center">
                <svg class="w-5 h-5 mr-2 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                Instruksi Pembayaran
            </h3>
            <p class="text-slate-300 text-sm mb-6 font-medium leading-relaxed">Transfer sesuai nominal di atas ke rekening BCA kami. Jadwal akan dikonfirmasi otomatis setelah admin memverifikasi mutasi.</p>
            
            <div class="bg-slate-800 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border border-slate-700 shadow-inner">
                <div>
                    <p class="text-xs font-extrabold tracking-widest text-slate-400 uppercase mb-1">Bank BCA</p>
                    <p class="font-mono text-2xl font-extrabold tracking-widest text-white">1234 567 890</p>
                    <p class="text-sm font-bold text-slate-400 mt-1">a.n. StikIn Rental</p>
                </div>
                <button class="w-full sm:w-auto px-5 py-3 rounded-xl bg-blue-600 text-white hover:bg-blue-500 font-extrabold text-sm flex items-center justify-center transition-colors brutal-shadow">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    Salin
                </button>
            </div>
        </div>
    </div>
    
    <div class="text-center mt-10">
        <a href="/" class="inline-flex items-center justify-center px-6 py-3 bg-white border-2 border-slate-200 text-slate-600 font-extrabold rounded-xl hover:bg-slate-50 transition-colors brutal-shadow text-sm">
            Kembali ke Beranda
        </a>
    </div>
</div>
@endsection
