@extends('layouts.app')

@section('content')
<div class="mb-6 sm:mb-10">
    <a href="{{ route('booking.units') }}" class="inline-flex items-center text-sm font-semibold text-slate-500 hover:text-slate-900 transition-colors">
        <div class="w-8 h-8 rounded-full bg-white border border-slate-200 shadow-sm flex items-center justify-center mr-3">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </div>
        Kembali ke Daftar Unit
    </a>
</div>

<div class="bg-white rounded-[1.5rem] sm:rounded-[2rem] border-2 border-slate-100 p-1 overflow-hidden brutal-shadow max-w-4xl mx-auto">
    <!-- Header Area -->
    <div class="p-6 sm:p-8 md:p-10 pb-8 border-b-2 border-slate-100 bg-slate-50/50 rounded-t-[1.3rem] sm:rounded-t-[1.8rem]">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <div class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold uppercase tracking-wider mb-3">
                    {{ $unit->type }}
                </div>
                <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">{{ $unit->name }}</h1>
                <p class="text-base sm:text-lg text-slate-500 mt-1 font-semibold">Rp{{ number_format($unit->price_per_hour, 0, ',', '.') }} <span class="text-sm font-medium text-slate-400">/jam</span></p>
            </div>
            
            <div class="flex items-center gap-4 sm:gap-6 bg-white px-4 py-2.5 rounded-xl border border-slate-200 shadow-sm">
                <div class="flex items-center text-sm font-semibold">
                    <div class="w-3 h-3 bg-blue-500 rounded-full mr-2"></div>
                    <span class="text-slate-700">Tersedia</span>
                </div>
                <div class="flex items-center text-sm font-semibold">
                    <div class="w-3 h-3 bg-slate-200 rounded-full mr-2 border border-slate-300"></div>
                    <span class="text-slate-400">Terisi</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Calendar Area -->
    <div x-data="bookingCalendar()" class="p-6 sm:p-8 md:p-10 space-y-8">
        <div class="flex items-center justify-between">
            <button class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl border border-slate-200 hover:border-blue-500 hover:text-blue-600 flex items-center justify-center transition-colors text-slate-400 active:bg-slate-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
            </button>
            <div class="text-center px-2">
                <h2 class="text-lg sm:text-xl font-bold text-slate-900" x-text="formattedDate">Hari Ini, 15 Juli 2026</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5 font-medium">Pilih jam mulai bermain</p>
            </div>
            <button class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl border border-slate-200 hover:border-blue-500 hover:text-blue-600 flex items-center justify-center transition-colors text-slate-400 active:bg-slate-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
            </button>
        </div>

        <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-3 sm:gap-4">
            <template x-for="time in times" :key="time.label">
                <button 
                    @click="if(time.available) selectTime(time.label)"
                    :class="[
                        time.available ? 'cursor-pointer active:scale-95' : 'opacity-50 cursor-not-allowed bg-slate-50 border-slate-200 text-slate-400',
                        selectedTime === time.label ? 'bg-blue-600 border-blue-600 text-white shadow-md' : (time.available ? 'bg-white border-slate-200 text-slate-700 hover:border-slate-300' : '')
                    ]"
                    class="py-3 px-2 rounded-xl border font-bold text-sm sm:text-base transition-all duration-150"
                >
                    <span x-text="time.label"></span>
                </button>
            </template>
        </div>

        <div class="pt-8 border-t border-slate-100 flex flex-col sm:flex-row sm:justify-end gap-4" x-show="selectedTime" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-cloak>
            <a :href="`{{ route('booking.form', $unit) }}?date=${selectedDate}&time=${selectedTime}`" class="w-full sm:w-auto inline-flex items-center justify-center py-4 px-8 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 transition-colors active:bg-blue-800 brutal-shadow">
                Lanjut Isi Form
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
        </div>
    </div>
</div>
@endsection
