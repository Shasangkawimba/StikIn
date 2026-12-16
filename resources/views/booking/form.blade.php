@extends('layouts.app')
@section('title', 'Booking - ' . $unit->name)

@section('content')
<div class="mb-6 max-w-lg mx-auto">
    <a href="{{ route('booking.schedule', $unit) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#585f67] hover:text-[#0058be] transition-colors font-inter">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        Kembali ke Jadwal
    </a>
</div>

<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-[24px] shadow-[0_4px_20px_rgba(30,41,59,0.03)] border border-[#c2c6d6]/40 p-6 sm:p-8" x-data="bookingForm()" x-init="init({{ $unit->price_per_hour }})">

        <div class="mb-8 pb-6 border-b border-[#c2c6d6]/40">
            <h1 class="text-xl sm:text-2xl font-bold text-[#111c2d] tracking-tight mb-2">Lengkapi Data</h1>
            <div class="flex flex-wrap items-center gap-2 text-[#585f67] text-sm font-medium">
                <span class="bg-[#f0f3ff] text-[#0058be] px-2 py-0.5 rounded text-xs font-bold font-inter">{{ $unit->name }}</span>
                <span class="font-inter text-xs">{{ request('date') ? \Carbon\Carbon::parse(request('date'))->format('d M Y') : 'Tanggal' }}, {{ request('time') ?? 'Jam' }}</span>
            </div>
        </div>

        @if($errors->any())
        <div class="mb-6 bg-[#ffdad6]/50 border border-[#ba1a1a]/20 rounded-xl p-4">
            <div class="flex items-start">
                <svg class="h-5 w-5 text-[#ba1a1a] mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                <div class="ml-3">
                    <h3 class="text-sm font-bold text-[#93000a]">Terdapat kesalahan:</h3>
                    <ul class="mt-1 list-disc list-inside text-sm text-[#ba1a1a] font-medium space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif

        <form action="{{ route('booking.store', $unit) }}" method="POST" class="space-y-6">
            @csrf
            <input type="hidden" name="ps_unit_id" value="{{ $unit->id }}">
            <input type="hidden" name="date" value="{{ old('date', request('date')) }}">
            <input type="hidden" name="start_time" value="{{ old('start_time', request('time')) }}">

            <div>
                <label for="customer_name" class="block text-[13px] font-bold text-[#424754] mb-2 font-inter uppercase tracking-wide">Nama Lengkap</label>
                <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name') }}" required
                    class="w-full px-4 py-3.5 rounded-[12px] bg-white border border-[#c2c6d6] text-[#111c2d] placeholder:text-[#585f67]/60 focus:border-[#0058be] focus:ring-[3px] focus:ring-[#0058be]/15 outline-none transition-all text-base font-semibold shadow-sm"
                    placeholder="Contoh: Budi Santoso">
            </div>

            <div>
                <label for="customer_whatsapp" class="block text-[13px] font-bold text-[#424754] mb-2 font-inter uppercase tracking-wide">Nomor WhatsApp</label>
                <input type="tel" name="customer_whatsapp" id="customer_whatsapp" value="{{ old('customer_whatsapp') }}" required
                    class="w-full px-4 py-3.5 rounded-[12px] bg-white border border-[#c2c6d6] text-[#111c2d] placeholder:text-[#585f67]/60 focus:border-[#0058be] focus:ring-[3px] focus:ring-[#0058be]/15 outline-none transition-all text-base font-semibold shadow-sm"
                    placeholder="081234567890">
                <p class="text-[11px] text-[#585f67] mt-2 font-medium">E-tiket akan dikirim ke nomor ini.</p>
            </div>

            <div>
                <label for="duration_hours" class="block text-[13px] font-bold text-[#424754] mb-2 font-inter uppercase tracking-wide">Durasi Bermain</label>
                <div class="relative">
                    <select name="duration_hours" id="duration_hours" x-model.number="duration"
                        class="w-full px-4 py-3.5 rounded-[12px] bg-white border border-[#c2c6d6] text-[#111c2d] focus:border-[#0058be] focus:ring-[3px] focus:ring-[#0058be]/15 outline-none transition-all text-base font-semibold appearance-none cursor-pointer shadow-sm">
                        <option value="1">1 Jam</option>
                        <option value="2">2 Jam</option>
                        <option value="3">3 Jam</option>
                        <option value="4">4 Jam</option>
                        <option value="5">5 Jam</option>
                    </select>
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-[#585f67]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                    </div>
                </div>
            </div>

            <div class="bg-[#f9f9ff] rounded-[16px] p-5 flex flex-col sm:flex-row sm:items-center justify-between mt-8 gap-5 border border-[#c2c6d6]/40">
                <div>
                    <p class="text-[11px] text-[#585f67] font-bold mb-1 uppercase tracking-widest font-inter">Total Pembayaran</p>
                    <p class="text-2xl font-bold text-[#111c2d] tracking-tight font-inter" x-text="formattedTotal">Rp{{ number_format($unit->price_per_hour, 0, ',', '.') }}</p>
                </div>
                <button type="submit" class="w-full sm:w-auto py-3.5 px-6 bg-[#0058be] text-white font-bold rounded-xl hover:bg-[#004395] active:scale-[0.98] transition-all shadow-[0_4px_12px_rgba(0,88,190,0.25)] text-sm font-inter">
                    Konfirmasi Booking
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
