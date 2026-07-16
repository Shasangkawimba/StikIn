@extends('layouts.app')
@section('title', 'E-Tiket Booking #' . str_pad($booking->id, 5, '0', STR_PAD_LEFT))

@section('content')
<div class="max-w-md mx-auto">
    <!-- Success Banner -->
    <div class="mb-6 flex flex-col items-center text-center">
        <div class="w-16 h-16 bg-[#0058be]/10 text-[#0058be] rounded-full flex items-center justify-center mb-4">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h1 class="text-2xl font-bold text-[#111c2d] tracking-tight">Booking Berhasil!</h1>
        <p class="text-[#585f67] mt-2 font-medium">Selesaikan pembayaran untuk mengamankan slot kamu.</p>
    </div>

    <!-- Ticket Card -->
    <div class="bg-white rounded-[24px] shadow-[0_4px_20px_rgba(30,41,59,0.03)] border border-[#c2c6d6]/40 overflow-hidden relative">
        <div class="p-8 pb-6 border-b border-dashed border-[#c2c6d6]/60">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <p class="text-[11px] text-[#585f67] uppercase tracking-widest font-bold mb-1 font-inter">No. Booking</p>
                    <p class="font-bold text-[#111c2d] font-inter">#{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</p>
                </div>
                <x-status-badge :status="$booking->status" />
            </div>

            <div class="mb-4">
                <h2 class="text-xl font-bold text-[#111c2d] tracking-tight">{{ $booking->psUnit->name }}</h2>
                <span class="inline-block mt-2 px-2 py-0.5 rounded text-[11px] font-bold uppercase tracking-widest bg-[#f0f3ff] text-[#0058be] font-inter">{{ $booking->psUnit->type }}</span>
            </div>
            
            <div class="space-y-4 pt-4 border-t border-[#f2f4f6]">
                <div class="flex justify-between items-center">
                    <p class="text-[13px] text-[#585f67] font-medium">Atas Nama</p>
                    <p class="font-semibold text-[#111c2d] text-right">{{ $booking->customer_name }}</p>
                </div>
                <div class="flex justify-between items-center">
                    <p class="text-[13px] text-[#585f67] font-medium">Jadwal Main</p>
                    <div class="text-right">
                        <p class="font-semibold text-[#111c2d] font-inter">{{ \Carbon\Carbon::parse($booking->date)->format('d M Y') }}</p>
                        <p class="text-sm text-[#0058be] font-bold font-inter mt-0.5">{{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} WIB</p>
                    </div>
                </div>
                <div class="flex justify-between items-center">
                    <p class="text-[13px] text-[#585f67] font-medium">Durasi</p>
                    <p class="font-semibold text-[#111c2d] font-inter">{{ $booking->duration_hours }} Jam</p>
                </div>
            </div>
        </div>

        <div class="p-8 pt-6 bg-[#f9f9ff]">
            <div class="flex justify-between items-center mb-6">
                <p class="text-[13px] font-bold text-[#585f67] uppercase tracking-widest font-inter">Total Harga</p>
                <p class="text-2xl font-bold text-[#0058be] font-inter tracking-tight">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</p>
            </div>

            @if($booking->status->value === 'PENDING_PAYMENT')
            <div class="bg-white rounded-xl border border-[#c2c6d6] p-4 text-center">
                <p class="text-xs text-[#585f67] mb-2 font-medium">Transfer ke rekening BCA:</p>
                
                <div class="flex items-center justify-center gap-2 mb-2 group relative" x-data="{ copied: false }">
                    <p class="font-mono font-bold text-lg text-[#111c2d] tracking-widest" id="bank-account">8273645192</p>
                    <button @click="navigator.clipboard.writeText('8273645192'); copied = true; setTimeout(() => copied = false, 2000)" class="text-[#0058be] p-1.5 hover:bg-[#f0f3ff] rounded-md transition-colors" title="Salin Rekening">
                        <svg x-show="!copied" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 011.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 00-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 01-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 00-3.375-3.375h-1.5a1.125 1.125 0 01-1.125-1.125v-1.5a3.375 3.375 0 00-3.375-3.375H9.75"/></svg>
                        <svg x-show="copied" style="display: none;" class="w-4 h-4 text-[#22C55E]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    </button>
                </div>
                
                <p class="text-[11px] font-bold text-[#111c2d] uppercase tracking-widest font-inter">a.n. StikIn Playstation</p>
                <div class="mt-4 pt-4 border-t border-[#f2f4f6]">
                    <a href="https://wa.me/6281234567890" target="_blank" class="w-full inline-flex items-center justify-center py-2.5 px-4 bg-[#22C55E]/10 text-[#166534] font-bold rounded-lg hover:bg-[#22C55E]/20 transition-all font-inter text-xs border border-[#22C55E]/20">
                        <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824z"/></svg>
                        Kirim Bukti Transfer
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
    
    <div class="mt-6 text-center">
        <a href="{{ route('booking.units') }}" class="text-sm font-semibold text-[#0058be] hover:text-[#004395] transition-colors font-inter">Booking Unit Lain</a>
    </div>
</div>
@endsection
