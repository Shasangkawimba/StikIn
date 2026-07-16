@extends('layouts.app')
@section('title', $unit->name . ' - Jadwal')

@section('content')
<div class="mb-6">
    <a href="{{ route('booking.units') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#585f67] hover:text-[#0058be] transition-colors font-inter">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        Kembali ke Daftar Unit
    </a>
</div>

<div class="bg-white rounded-[24px] shadow-[0_4px_20px_rgba(30,41,59,0.03)] border border-[#c2c6d6]/40 overflow-hidden max-w-3xl mx-auto">
    <!-- Header -->
    <div class="p-6 sm:p-8 border-b border-[#c2c6d6]/40 bg-white">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <span class="inline-block px-2.5 py-1 rounded-md bg-[#f0f3ff] text-[#0058be] text-[11px] font-bold uppercase tracking-widest font-inter mb-3">{{ $unit->type }}</span>
                <h1 class="text-2xl sm:text-3xl font-bold text-[#111c2d] tracking-tight">{{ $unit->name }}</h1>
                <p class="text-lg text-[#0058be] mt-1 font-bold font-inter">Rp{{ number_format($unit->price_per_hour, 0, ',', '.') }} <span class="text-sm text-[#585f67] font-semibold">/jam</span></p>
            </div>

            <div class="flex items-center gap-4 px-4 py-2.5 rounded-xl bg-[#f9f9ff] border border-[#c2c6d6]/40 font-inter">
                <div class="flex items-center gap-1.5 text-xs font-semibold">
                    <span class="w-2 h-2 bg-[#0058be] rounded-full shadow-[0_0_6px_rgba(0,88,190,0.3)]"></span>
                    <span class="text-[#111c2d]">Tersedia</span>
                </div>
                <div class="flex items-center gap-1.5 text-xs font-semibold">
                    <span class="w-2 h-2 bg-[#c2c6d6] rounded-full"></span>
                    <span class="text-[#585f67]">Terisi</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Calendar Area -->
    <div x-data="bookingCalendar({{ $unit->id }})" class="p-6 sm:p-8 space-y-6 relative min-h-[280px] bg-[#f9f9ff]/30">

        <!-- Loading Overlay -->
        <div x-show="isLoading" class="absolute inset-0 z-10 bg-white/80 backdrop-blur-sm flex items-center justify-center rounded-b-[24px]" x-transition>
            <div class="flex flex-col items-center">
                <svg class="animate-spin h-7 w-7 text-[#0058be]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <p class="text-xs font-semibold text-[#585f67] mt-3 font-inter">Memuat jadwal...</p>
            </div>
        </div>

        <!-- Date Navigation -->
        <div class="flex items-center justify-between">
            <button @click="prevDay()" :disabled="selectedDate <= minDate" :class="selectedDate <= minDate ? 'opacity-50 cursor-not-allowed' : 'hover:text-[#0058be] hover:border-[#0058be] hover:bg-[#f0f3ff] active:scale-95'" class="w-10 h-10 rounded-xl bg-white border border-[#c2c6d6] flex items-center justify-center text-[#585f67] transition-all shadow-[0_2px_4px_rgba(30,41,59,0.02)]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
            </button>
            <div class="text-center relative group">
                <input type="date" x-model="selectedDate" :min="minDate" :max="maxDate" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" aria-label="Pilih Tanggal">
                <div class="flex items-center justify-center gap-2 text-base sm:text-lg font-bold text-[#111c2d] group-hover:text-[#0058be] transition-colors">
                    <span x-text="formattedDate"></span>
                    <svg class="w-4 h-4 text-[#0058be]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>
                </div>
                <p class="text-xs text-[#585f67] mt-0.5 font-medium">Pilih jam mulai bermain</p>
            </div>
            <button @click="nextDay()" :disabled="selectedDate >= maxDate" :class="selectedDate >= maxDate ? 'opacity-50 cursor-not-allowed' : 'hover:text-[#0058be] hover:border-[#0058be] hover:bg-[#f0f3ff] active:scale-95'" class="w-10 h-10 rounded-xl bg-white border border-[#c2c6d6] flex items-center justify-center text-[#585f67] transition-all shadow-[0_2px_4px_rgba(30,41,59,0.02)]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
            </button>
        </div>

        <!-- Time Slots -->
        <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-3 font-inter">
            <template x-for="time in times" :key="time.label">
                <button
                    @click="if(time.available) selectTime(time.label)"
                    :class="[
                        time.available ? 'cursor-pointer active:scale-95' : 'cursor-not-allowed opacity-50',
                        selectedTime === time.label
                            ? 'bg-[#0058be] border-[#0058be] text-white shadow-[0_4px_12px_rgba(0,88,190,0.25)]'
                            : (time.available
                                ? 'bg-white border-[#c2c6d6] text-[#424754] hover:border-[#0058be] hover:text-[#0058be] hover:bg-[#f0f3ff]'
                                : 'bg-[#f9f9ff] border-[#c2c6d6]/60 text-[#585f67]')
                    ]"
                    class="py-3 rounded-[12px] border text-sm font-bold transition-all duration-200"
                >
                    <span x-text="time.label"></span>
                </button>
            </template>
        </div>

        <!-- CTA -->
        <div class="pt-8 border-t border-[#c2c6d6]/40 flex justify-end" x-show="selectedTime" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-1 translate-y-0" x-cloak>
            <a :href="`{{ route('booking.form', $unit) }}?date=${selectedDate}&time=${selectedTime}`" class="w-full sm:w-auto inline-flex items-center justify-center py-3.5 px-6 bg-[#0058be] text-white font-bold rounded-xl hover:bg-[#004395] transition-all active:scale-[0.98] shadow-[0_4px_12px_rgba(0,88,190,0.2)] text-sm font-inter">
                Lanjut Isi Form
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>
    </div>
</div>
@endsection
