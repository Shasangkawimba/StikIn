@extends('layouts.app')
@section('title', 'Unit PlayStation')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Daftar Unit</h1>
        <p class="text-sm font-medium text-slate-500 mt-1">Kelola konsol PlayStation yang tersedia untuk dirental.</p>
    </div>
    <a href="{{ route('admin.units.create') }}" class="w-full sm:w-auto px-5 py-3 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 active:bg-blue-800 transition-colors brutal-shadow flex items-center justify-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
        Tambah Unit
    </a>
</div>

@if(session('success'))
<div class="mb-6 bg-green-50 border-2 border-green-200 rounded-xl p-4 flex items-center">
    <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
    <p class="text-sm font-bold text-green-700">{{ session('success') }}</p>
</div>
@endif

<!-- Desktop Table View -->
<div class="hidden md:block bg-white rounded-2xl border-2 border-slate-100 brutal-shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-xs font-bold uppercase tracking-wider">
                    <th class="px-6 py-4 whitespace-nowrap">Nama Unit</th>
                    <th class="px-6 py-4 whitespace-nowrap">Tipe</th>
                    <th class="px-6 py-4 whitespace-nowrap">Harga / Jam</th>
                    <th class="px-6 py-4 whitespace-nowrap">Status</th>
                    <th class="px-6 py-4 text-right whitespace-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @foreach($units as $unit)
                <tr class="hover:bg-slate-50/80 transition-colors group">
                    <td class="px-6 py-5 font-bold text-slate-900 text-base whitespace-nowrap flex items-center">
                        <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center mr-4 border border-slate-200">
                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        {{ $unit->name }}
                    </td>
                    <td class="px-6 py-5">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-slate-100 border border-slate-200 text-slate-700 text-xs font-bold uppercase tracking-wider">
                            {{ $unit->type }}
                        </span>
                    </td>
                    <td class="px-6 py-5 font-extrabold text-slate-900 text-base whitespace-nowrap">Rp{{ number_format($unit->price_per_hour, 0, ',', '.') }}</td>
                    <td class="px-6 py-5 whitespace-nowrap">
                        @if($unit->is_active)
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-green-50 border border-green-200 text-green-700">Aktif</span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-slate-100 border border-slate-200 text-slate-500">Nonaktif</span>
                        @endif
                    </td>
                    <td class="px-6 py-5 text-right space-x-2 whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity">
                        <a href="{{ route('admin.units.edit', $unit) }}" class="inline-block text-blue-700 font-bold hover:bg-blue-100 bg-blue-50 px-4 py-2 rounded-xl transition-colors border border-blue-200 shadow-sm">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Mobile Card View -->
<div class="md:hidden space-y-4">
    @foreach($units as $unit)
    <div class="bg-white rounded-2xl border-2 border-slate-100 brutal-shadow p-5 space-y-4 flex flex-col">
        <div class="flex items-start justify-between">
            <div class="flex items-center">
                <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center mr-3 border border-slate-200 shrink-0">
                    <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900 text-lg">{{ $unit->name }}</h3>
                    <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md bg-slate-100 border border-slate-200 text-slate-700 text-[10px] font-bold uppercase tracking-wider mt-1">
                        {{ $unit->type }}
                    </span>
                </div>
            </div>
            
            @if($unit->is_active)
                <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-bold bg-green-50 border border-green-200 text-green-700 shrink-0">Aktif</span>
            @else
                <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-bold bg-slate-100 border border-slate-200 text-slate-500 shrink-0">Nonaktif</span>
            @endif
        </div>
        
        <div class="flex items-center justify-between pt-3 border-t border-slate-100 mt-1">
            <p class="font-extrabold text-slate-900 text-xl">Rp{{ number_format($unit->price_per_hour, 0, ',', '.') }} <span class="text-xs font-medium text-slate-500">/jam</span></p>
            <a href="{{ route('admin.units.edit', $unit) }}" class="text-blue-700 font-bold bg-blue-50 hover:bg-blue-100 px-4 py-2 rounded-xl border border-blue-200 shadow-sm transition-colors">Edit</a>
        </div>
    </div>
    @endforeach
</div>
@endsection
