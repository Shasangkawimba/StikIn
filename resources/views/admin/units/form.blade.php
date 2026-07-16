@extends('layouts.app')
@section('title', isset($unit) ? 'Edit Unit PlayStation' : 'Tambah Unit PlayStation')

@section('content')
<div class="mb-6 flex items-center">
    <a href="{{ route('admin.units.index') }}" class="mr-4 text-[#585f67] hover:text-[#0058be] transition-colors p-2 bg-white rounded-lg border border-[#c2c6d6] shadow-sm hover:border-[#0058be]">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#111c2d] tracking-tight">{{ isset($unit) ? 'Edit Unit' : 'Tambah Unit Baru' }}</h1>
        <p class="text-sm text-[#585f67] mt-1 font-medium">{{ isset($unit) ? 'Perbarui informasi konsol yang sudah ada.' : 'Tambahkan konsol PlayStation baru ke sistem.' }}</p>
    </div>
</div>

<div class="max-w-2xl bg-white rounded-[24px] shadow-[0_4px_20px_rgba(30,41,59,0.03)] border border-[#c2c6d6]/40 p-6 sm:p-8">
    @if($errors->any())
    <div class="mb-6 bg-[#ffdad6]/50 border border-[#ba1a1a]/20 rounded-xl p-4 flex items-start">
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
    @endif

    <form action="{{ isset($unit) ? route('admin.units.update', $unit) : route('admin.units.store') }}" method="POST" class="space-y-6">
        @csrf
        @if(isset($unit))
            @method('PUT')
        @endif

        <div>
            <label for="name" class="block text-[13px] font-bold text-[#424754] mb-2 font-inter uppercase tracking-wide">Nama Unit</label>
            <input type="text" name="name" id="name" value="{{ old('name', $unit->name ?? '') }}" required
                class="w-full px-4 py-3.5 rounded-[12px] bg-white border border-[#c2c6d6] text-[#111c2d] placeholder:text-[#585f67]/60 focus:border-[#0058be] focus:ring-[3px] focus:ring-[#0058be]/15 outline-none transition-all text-base font-semibold shadow-sm"
                placeholder="Contoh: PS5 - Unit 1">
        </div>

        <div>
            <label for="type" class="block text-[13px] font-bold text-[#424754] mb-2 font-inter uppercase tracking-wide">Tipe Konsol</label>
            <div class="relative">
                <select name="type" id="type" required
                    class="w-full px-4 py-3.5 rounded-[12px] bg-white border border-[#c2c6d6] text-[#111c2d] focus:border-[#0058be] focus:ring-[3px] focus:ring-[#0058be]/15 outline-none transition-all text-base font-semibold appearance-none cursor-pointer shadow-sm">
                    <option value="PS3" {{ old('type', $unit->type ?? '') == 'PS3' ? 'selected' : '' }}>PlayStation 3</option>
                    <option value="PS4" {{ old('type', $unit->type ?? '') == 'PS4' ? 'selected' : '' }}>PlayStation 4</option>
                    <option value="PS5" {{ old('type', $unit->type ?? '') == 'PS5' ? 'selected' : '' }}>PlayStation 5</option>
                </select>
                <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-[#585f67]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                </div>
            </div>
        </div>

        <div>
            <label for="price_per_hour" class="block text-[13px] font-bold text-[#424754] mb-2 font-inter uppercase tracking-wide">Harga Per Jam (Rp)</label>
            <input type="number" name="price_per_hour" id="price_per_hour" value="{{ old('price_per_hour', $unit->price_per_hour ?? '') }}" required min="1"
                class="w-full px-4 py-3.5 rounded-[12px] bg-white border border-[#c2c6d6] text-[#111c2d] placeholder:text-[#585f67]/60 focus:border-[#0058be] focus:ring-[3px] focus:ring-[#0058be]/15 outline-none transition-all text-base font-semibold shadow-sm"
                placeholder="Contoh: 15000">
        </div>

        <div class="pt-2">
            <label class="flex items-start p-4 rounded-xl border border-[#c2c6d6]/60 bg-[#f9f9ff] cursor-pointer hover:border-[#0058be]/50 transition-colors">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $unit->is_active ?? true) ? 'checked' : '' }}
                    class="w-5 h-5 text-[#0058be] bg-white border-[#c2c6d6] rounded focus:ring-[#0058be] focus:ring-offset-0 mt-0.5">
                <div class="ml-3">
                    <span class="block text-sm font-bold text-[#111c2d]">Aktifkan Unit Ini</span>
                    <span class="block text-[11px] font-medium text-[#585f67] mt-0.5">Jika tidak dicentang, unit akan disembunyikan dari halaman booking publik.</span>
                </div>
            </label>
        </div>

        <div class="pt-6 mt-4 flex gap-3 border-t border-[#c2c6d6]/40">
            <button type="submit" class="flex-1 py-3.5 px-6 bg-[#0058be] hover:bg-[#004395] text-white font-bold rounded-xl transition-all shadow-[0_4px_12px_rgba(0,88,190,0.25)] active:scale-[0.98] text-sm font-inter">
                Simpan Unit
            </button>
            <a href="{{ route('admin.units.index') }}" class="py-3.5 px-6 bg-white border border-[#c2c6d6] text-[#424754] hover:bg-[#f0f3ff] hover:text-[#0058be] hover:border-[#0058be] font-bold rounded-xl transition-all active:scale-[0.98] shadow-sm text-sm font-inter">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
