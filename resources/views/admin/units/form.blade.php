@extends('layouts.app')
@section('title', 'Form Unit PlayStation')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.units.index') }}" class="inline-flex items-center text-sm font-semibold text-slate-500 hover:text-slate-900 transition-colors mb-4">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Kembali ke Daftar Unit
    </a>
    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Data Unit PlayStation</h1>
    <p class="text-sm font-medium text-slate-500 mt-1">Tambah unit baru atau perbarui detail unit yang sudah ada.</p>
</div>

<div class="max-w-2xl bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <form action="{{ route('admin.units.index') }}" method="GET" class="p-6 sm:p-8 space-y-6">
        <!-- Dummy form for UI Review -->
        
        <div>
            <label for="name" class="block text-sm font-bold text-slate-700 mb-2">Nama Unit</label>
            <input type="text" name="name" id="name" value="PS5 - Unit 4 (Dummy)" required
                class="w-full px-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all font-semibold text-slate-900 placeholder:text-slate-400 placeholder:font-normal"
                placeholder="Contoh: PS5 - Unit 1">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label for="type" class="block text-sm font-bold text-slate-700 mb-2">Tipe Konsol</label>
                <div class="relative">
                    <select name="type" id="type" required
                        class="w-full px-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all font-semibold text-slate-900 appearance-none cursor-pointer">
                        <option value="PS5" selected>PlayStation 5</option>
                        <option value="PS4">PlayStation 4</option>
                    </select>
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
            </div>

            <div>
                <label for="price_per_hour" class="block text-sm font-bold text-slate-700 mb-2">Harga Sewa / Jam</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <span class="text-slate-400 font-medium">Rp</span>
                    </div>
                    <input type="number" name="price_per_hour" id="price_per_hour" value="15000" required
                        class="w-full pl-12 pr-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all font-semibold text-slate-900 placeholder:text-slate-400 placeholder:font-normal"
                        placeholder="15000">
                </div>
            </div>
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-3">Status Operasional</label>
            <div class="flex items-center gap-6 p-4 rounded-xl border border-slate-200 bg-slate-50/50">
                <label class="flex items-center cursor-pointer group">
                    <div class="relative flex items-center justify-center w-5 h-5 mr-3">
                        <input type="radio" name="is_active" value="1" class="peer sr-only" checked>
                        <div class="w-5 h-5 rounded-full border-2 border-slate-300 peer-checked:border-blue-600 transition-colors"></div>
                        <div class="absolute w-2.5 h-2.5 rounded-full bg-blue-600 opacity-0 peer-checked:opacity-100 transition-opacity scale-50 peer-checked:scale-100"></div>
                    </div>
                    <span class="text-sm font-semibold text-slate-700 group-hover:text-slate-900 transition-colors">Aktif (Bisa dibooking)</span>
                </label>
                
                <label class="flex items-center cursor-pointer group">
                    <div class="relative flex items-center justify-center w-5 h-5 mr-3">
                        <input type="radio" name="is_active" value="0" class="peer sr-only">
                        <div class="w-5 h-5 rounded-full border-2 border-slate-300 peer-checked:border-slate-600 transition-colors"></div>
                        <div class="absolute w-2.5 h-2.5 rounded-full bg-slate-600 opacity-0 peer-checked:opacity-100 transition-opacity scale-50 peer-checked:scale-100"></div>
                    </div>
                    <span class="text-sm font-semibold text-slate-700 group-hover:text-slate-900 transition-colors">Nonaktif (Rusak / Maintenis)</span>
                </label>
            </div>
        </div>
        
        <div class="pt-4 border-t border-slate-100 flex gap-3">
            <button type="submit" class="w-full sm:w-auto px-6 py-3.5 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 transition-colors text-sm shadow-sm flex items-center justify-center">
                Simpan Unit
            </button>
            <a href="{{ route('admin.units.index') }}" class="w-full sm:w-auto px-6 py-3.5 bg-white text-slate-700 font-bold rounded-xl hover:bg-slate-50 transition-colors text-sm border border-slate-200 shadow-sm flex items-center justify-center">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
