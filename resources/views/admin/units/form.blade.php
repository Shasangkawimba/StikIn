@extends('layouts.app')
@section('title', isset($unit) ? 'Edit Unit PlayStation' : 'Tambah Unit PlayStation')

@section('content')
<div class="mb-6 flex items-center">
    <a href="{{ route('admin.units.index') }}" class="mr-4 text-slate-400 hover:text-slate-600 transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ isset($unit) ? 'Edit Unit' : 'Tambah Unit Baru' }}</h1>
        <p class="text-sm font-medium text-slate-500 mt-1">{{ isset($unit) ? 'Perbarui informasi konsol yang sudah ada.' : 'Tambahkan konsol PlayStation baru ke sistem.' }}</p>
    </div>
</div>

<div class="max-w-2xl bg-white rounded-2xl border-2 border-slate-100 brutal-shadow p-6 sm:p-8">
    @if($errors->any())
    <div class="mb-6 bg-red-50 border-2 border-red-200 rounded-xl p-4">
        <div class="flex items-start">
            <svg class="h-5 w-5 text-red-500 mt-0.5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            <div>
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

    <form action="{{ isset($unit) ? route('admin.units.update', $unit) : route('admin.units.store') }}" method="POST" class="space-y-6">
        @csrf
        @if(isset($unit))
            @method('PUT')
        @endif

        <div>
            <label for="name" class="block text-sm font-bold text-slate-700 mb-2">Nama Unit</label>
            <input type="text" name="name" id="name" value="{{ old('name', $unit->name ?? '') }}" required
                class="w-full px-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all font-semibold text-slate-900 placeholder:text-slate-400 placeholder:font-normal"
                placeholder="Contoh: PS5 - Unit 1">
        </div>

        <div>
            <label for="type" class="block text-sm font-bold text-slate-700 mb-2">Tipe Konsol</label>
            <select name="type" id="type" required
                class="w-full px-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all font-semibold text-slate-900 appearance-none cursor-pointer">
                <option value="PS3" {{ old('type', $unit->type ?? '') == 'PS3' ? 'selected' : '' }}>PlayStation 3</option>
                <option value="PS4" {{ old('type', $unit->type ?? '') == 'PS4' ? 'selected' : '' }}>PlayStation 4</option>
                <option value="PS5" {{ old('type', $unit->type ?? '') == 'PS5' ? 'selected' : '' }}>PlayStation 5</option>
            </select>
        </div>

        <div>
            <label for="price_per_hour" class="block text-sm font-bold text-slate-700 mb-2">Harga Per Jam (Rp)</label>
            <input type="number" name="price_per_hour" id="price_per_hour" value="{{ old('price_per_hour', $unit->price_per_hour ?? '') }}" required min="1"
                class="w-full px-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all font-semibold text-slate-900 placeholder:text-slate-400 placeholder:font-normal"
                placeholder="Contoh: 15000">
        </div>

        <div class="pt-2">
            <label class="flex items-center p-4 rounded-xl border border-slate-200 bg-slate-50 cursor-pointer hover:bg-slate-100 transition-colors">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $unit->is_active ?? true) ? 'checked' : '' }}
                    class="w-5 h-5 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
                <div class="ml-3">
                    <span class="block text-sm font-bold text-slate-900">Aktifkan Unit Ini</span>
                    <span class="block text-xs font-medium text-slate-500 mt-0.5">Jika tidak dicentang, unit akan disembunyikan dari halaman booking publik.</span>
                </div>
            </label>
        </div>

        <div class="pt-4 border-t-2 border-slate-100 flex gap-4">
            <button type="submit" class="flex-1 py-3.5 px-6 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-bold rounded-xl transition-colors brutal-shadow">
                Simpan Unit
            </button>
            <a href="{{ route('admin.units.index') }}" class="py-3.5 px-6 bg-white border-2 border-slate-200 text-slate-700 hover:bg-slate-50 font-bold rounded-xl transition-colors brutal-shadow">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
