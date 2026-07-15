@extends('layouts.app')

@section('content')
<div class="mb-6 sm:mb-10">
    <a href="{{ route('booking.schedule', $unit) }}" class="inline-flex items-center text-sm font-semibold text-slate-500 hover:text-slate-900 transition-colors">
        <div class="w-8 h-8 rounded-full bg-white border border-slate-200 shadow-sm flex items-center justify-center mr-3">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </div>
        Kembali ke Jadwal
    </a>
</div>

<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-[1.5rem] sm:rounded-[2rem] border-2 border-slate-100 p-6 sm:p-8 md:p-12 overflow-hidden brutal-shadow" x-data="bookingForm()" x-init="init({{ $unit->price_per_hour }})">
        
        <div class="mb-8 sm:mb-10 pb-6 sm:pb-8 border-b border-slate-100">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mb-3">Data Pemesan</h1>
            <div class="flex flex-wrap items-center gap-2 text-slate-500 font-semibold text-sm">
                <span class="bg-slate-100 text-slate-700 px-2.5 py-1 rounded-md">{{ $unit->name }}</span>
                <span>&middot;</span>
                <span>{{ request('date') ? \Carbon\Carbon::parse(request('date'))->format('d M Y') : 'Tanggal' }}, {{ request('time') ?? 'Jam' }}</span>
            </div>
        </div>

        @if($errors->any())
        <div class="mb-8 bg-red-50 border-2 border-red-100 rounded-xl p-4">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-bold text-red-800">Terdapat kesalahan:</h3>
                    <ul class="mt-1 list-disc list-inside text-sm font-medium text-red-700 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif

        <form action="{{ route('booking.store', $unit) }}" method="POST" class="space-y-6 sm:space-y-8">
            @csrf
            <input type="hidden" name="date" value="{{ old('date', request('date')) }}">
            <input type="hidden" name="start_time" value="{{ old('start_time', request('time')) }}">
            
            <div>
                <label for="customer_name" class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap</label>
                <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name') }}" required
                    class="w-full px-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all font-semibold text-slate-900 placeholder:text-slate-400 placeholder:font-normal"
                    placeholder="Contoh: Budi Santoso">
            </div>

            <div>
                <label for="customer_whatsapp" class="block text-sm font-bold text-slate-700 mb-2">Nomor WhatsApp</label>
                <input type="tel" name="customer_whatsapp" id="customer_whatsapp" value="{{ old('customer_whatsapp') }}" required
                    class="w-full px-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all font-semibold text-slate-900 placeholder:text-slate-400 placeholder:font-normal"
                    placeholder="08123456789">
                <p class="text-xs font-semibold text-slate-400 mt-2 flex items-center">
                    <svg class="w-4 h-4 mr-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    E-tiket akan dikirim ke nomor ini.
                </p>
            </div>

            <div>
                <label for="duration_hours" class="block text-sm font-bold text-slate-700 mb-2">Durasi Bermain</label>
                <div class="relative">
                    <select name="duration_hours" id="duration_hours" x-model.number="duration"
                        class="w-full px-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all font-semibold text-slate-900 appearance-none cursor-pointer">
                        <option value="1">1 Jam</option>
                        <option value="2">2 Jam</option>
                        <option value="3">3 Jam</option>
                        <option value="4">4 Jam</option>
                        <option value="5">5 Jam</option>
                    </select>
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
            </div>

            <div class="bg-blue-50 border border-blue-100 rounded-xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between mt-8 gap-4">
                <div>
                    <p class="text-blue-800 font-semibold text-sm mb-0.5">Total Pembayaran</p>
                    <p class="text-2xl sm:text-3xl font-extrabold text-blue-600 tracking-tight" x-text="formattedTotal">Rp{{ number_format($unit->price_per_hour, 0, ',', '.') }}</p>
                </div>
                <button type="submit" class="w-full sm:w-auto py-3.5 px-6 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-bold rounded-xl transition-colors text-center whitespace-nowrap brutal-shadow">
                    Konfirmasi Booking
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
