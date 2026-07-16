@props(['unit'])

<a href="{{ route('booking.schedule', $unit->id) }}" class="block bg-[#ffffff] rounded-3xl p-6 group hover:border-[#0058be] hover:shadow-[0_8px_30px_rgba(30,41,59,0.08)] transition-all duration-300 border border-transparent shadow-[0_4px_20px_rgba(30,41,59,0.03)] relative overflow-hidden">
    
    <div class="absolute inset-0 border border-[#c2c6d6]/40 rounded-3xl pointer-events-none group-hover:border-[#0058be] transition-colors duration-300"></div>

    <div class="flex justify-between items-start mb-8 relative z-10">
        <span class="px-2.5 py-1 rounded-md bg-[#f0f3ff] text-[#0058be] text-[11px] font-bold uppercase tracking-widest font-inter">
            {{ $unit->type }}
        </span>

        <span class="flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-widest text-[#22C55E] font-inter">
            <span class="relative flex h-1.5 w-1.5">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#22C55E] opacity-75"></span>
                <span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-[#22C55E]"></span>
            </span>
            Tersedia
        </span>
    </div>

    <div class="mb-6 relative z-10">
        <h3 class="text-xl font-bold text-[#111c2d] mb-1 tracking-tight group-hover:text-[#0058be] transition-colors">
            {{ $unit->name }}
        </h3>
    </div>

    <div class="pt-5 border-t border-[#c2c6d6]/40 flex items-end justify-between relative z-10">
        <div>
            <p class="text-[11px] font-semibold text-[#585f67] mb-1 uppercase tracking-widest font-inter">Per jam</p>
            <p class="text-2xl font-bold text-[#111c2d] tracking-tight font-inter">
                Rp{{ number_format($unit->price_per_hour, 0, ',', '.') }}
            </p>
        </div>

        <div class="w-10 h-10 rounded-xl bg-[#f0f3ff] text-[#0058be] flex items-center justify-center group-hover:bg-[#0058be] group-hover:text-white transition-all duration-300">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
        </div>
    </div>
</a>
