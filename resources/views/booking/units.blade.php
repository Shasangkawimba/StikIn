@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto text-center mb-16 mt-4 sm:mt-8">
    <div class="inline-flex items-center justify-center px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-xs sm:text-sm font-extrabold mb-8 brutal-shadow">
        <span class="relative flex h-2.5 w-2.5 mr-2.5">
          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
          <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-blue-500"></span>
        </span>
        Buka Setiap Hari 10:00 - 22:00
    </div>
    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-[#1E293B] tracking-tight mb-6 leading-[1.15]">
        Main PS Tanpa <br class="hidden sm:block" />
        <span class="text-blue-600 relative inline-block">
            Drama Rebutan.
            <svg class="absolute w-full h-3 -bottom-1 left-0 text-blue-200 -z-10" viewBox="0 0 100 10" preserveAspectRatio="none"><path d="M0 5 Q 50 10 100 5" stroke="currentColor" stroke-width="4" fill="none"/></svg>
        </span>
    </h1>
    <p class="text-base sm:text-lg text-slate-500 max-w-xl mx-auto font-medium">
        Pilih konsol favoritmu, cek jadwal kosong secara real-time, dan booking langsung dari HP tanpa perlu chat admin.
    </p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
    @foreach($units as $unit)
        <x-ps-unit-card :unit="$unit" />
    @endforeach
</div>
@endsection
