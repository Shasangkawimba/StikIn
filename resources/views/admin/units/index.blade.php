@extends('layouts.app')
@section('title', 'Daftar Unit PlayStation')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#111c2d] tracking-tight">Unit PlayStation</h1>
        <p class="text-sm text-[#585f67] mt-1 font-medium">Kelola daftar konsol yang tersedia untuk disewakan.</p>
    </div>
    
    <a href="{{ route('admin.units.create') }}" class="inline-flex items-center justify-center py-2.5 px-5 bg-[#0058be] text-white font-bold rounded-xl hover:bg-[#004395] active:scale-[0.98] transition-all shadow-[0_4px_12px_rgba(0,88,190,0.25)] text-sm font-inter">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
        Tambah Unit
    </a>
</div>

<div class="bg-white rounded-[24px] border border-[#c2c6d6]/40 shadow-[0_4px_20px_rgba(30,41,59,0.03)] overflow-hidden">
    
    @if(session('success'))
    <div class="bg-[#22C55E]/10 border-b border-[#22C55E]/20 p-4">
        <div class="flex items-center justify-center">
            <svg class="h-5 w-5 text-[#166534] mr-2" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p class="text-sm font-bold text-[#166534]">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    <div class="overflow-x-auto min-h-[400px]">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#f9f9ff] border-b border-[#c2c6d6]/40 text-[11px] uppercase tracking-widest font-bold text-[#585f67] font-inter">
                    <th class="py-4 px-6 whitespace-nowrap">Info Unit</th>
                    <th class="py-4 px-6 whitespace-nowrap">Harga / Jam</th>
                    <th class="py-4 px-6 whitespace-nowrap text-center">Status</th>
                    <th class="py-4 px-6 whitespace-nowrap text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#c2c6d6]/40">
                @foreach($units as $unit)
                <tr class="hover:bg-[#f0f3ff]/50 transition-colors group">
                    <td class="py-4 px-6 whitespace-nowrap">
                        <p class="font-bold text-[#111c2d]">{{ $unit->name }}</p>
                        <p class="text-xs font-semibold text-[#0058be] mt-0.5 font-inter bg-[#f0f3ff] inline-block px-1.5 py-0.5 rounded">{{ $unit->type }}</p>
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap">
                        <p class="font-bold text-[#111c2d] font-inter">Rp{{ number_format($unit->price_per_hour, 0, ',', '.') }}</p>
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap text-center">
                        @if($unit->is_active)
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-widest font-inter bg-[#22C55E]/15 text-[#166534] border border-[#22C55E]/20">Aktif</span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-widest font-inter bg-[#64748B]/15 text-[#334155] border border-[#64748B]/20">Nonaktif</span>
                        @endif
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap text-right">
                        <a href="{{ route('admin.units.edit', $unit) }}" class="inline-flex items-center justify-center p-2 bg-white text-[#585f67] rounded-lg hover:bg-[#f0f3ff] hover:text-[#0058be] hover:border-[#0058be] transition-colors border border-[#c2c6d6] shadow-sm" title="Edit Unit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125"/></svg>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
