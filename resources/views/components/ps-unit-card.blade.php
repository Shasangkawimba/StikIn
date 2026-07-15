@props(['unit'])

<div class="bg-white rounded-[24px] border-2 border-slate-100 p-6 sm:p-7 flex flex-col group brutal-shadow">
    
    <!-- Header: Console Type & Status -->
    <div class="flex justify-between items-start mb-6">
        <div class="inline-flex items-center justify-center px-4 py-1.5 rounded-full bg-blue-50 text-blue-600 text-xs font-extrabold uppercase tracking-wide">
            {{ $unit->type }}
        </div>
        
        <div class="flex items-center gap-2 bg-emerald-50 px-3 py-1.5 rounded-full">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
            </span>
            <span class="text-xs font-extrabold text-emerald-600 uppercase tracking-wide">Tersedia</span>
        </div>
    </div>

    <!-- Title & Icon -->
    <div class="flex-grow">
        <h3 class="text-2xl font-extrabold text-[#1E293B] mb-2 leading-tight">
            {{ $unit->name }}
        </h3>
        <div class="w-16 h-16 rounded-2xl bg-slate-50 border-2 border-slate-100 flex items-center justify-center text-slate-400 mt-5 mb-8 group-hover:bg-blue-500 group-hover:text-white group-hover:border-blue-500 transition-colors duration-300">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
    </div>

    <!-- Footer: Price & CTA -->
    <div class="pt-6 border-t-2 border-slate-100 flex items-center justify-between">
        <div>
            <p class="text-[11px] font-extrabold text-slate-400 uppercase tracking-widest mb-0.5">Tarif Sewa</p>
            <p class="text-xl font-extrabold text-[#1E293B]">
                Rp{{ number_format($unit->price_per_hour, 0, ',', '.') }}<span class="text-sm text-slate-400 font-bold">/jam</span>
            </p>
        </div>
        
        <a href="{{ route('booking.schedule', $unit->id) }}" class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
        </a>
    </div>
</div>
