@extends('layouts.app')
@section('title', 'Daftar Unit')

@section('content')
<div class="max-w-3xl mx-auto text-center mb-16 mt-4 sm:mt-8">
    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#0058be]/10 border border-[#0058be]/20 text-[#0058be] text-xs font-bold font-inter mb-8">
        <span class="relative flex h-1.5 w-1.5">
          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#0058be] opacity-75"></span>
          <span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-[#0058be]"></span>
        </span>
        Buka Setiap Hari 10:00 - 22:00
    </div>
    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-[#111c2d] tracking-tight mb-6 leading-[1.1]">
        Main PS Tanpa<br class="hidden sm:block" />
        <span class="text-[#0058be]">Drama Rebutan.</span>
    </h1>
    <p class="text-base sm:text-lg text-[#585f67] max-w-xl mx-auto font-medium leading-relaxed">
        Pilih konsol favoritmu, cek jadwal kosong real-time, dan booking langsung dari HP.
    </p>
</div>

<!-- Fitur Bento Grid -->
<section id="fasilitas" class="mb-24 pt-8">
    <!-- 12-column grid for precise bento layout -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
        
        <!-- Big Bento Cell (8 cols) -->
        <div class="md:col-span-8 bg-[#0058be] rounded-3xl p-8 sm:p-10 flex flex-col justify-between min-h-[320px] relative overflow-hidden">
            <div class="relative z-10">
                <span class="inline-block px-3 py-1 bg-white/20 text-white rounded-lg text-xs font-bold font-inter mb-6 backdrop-blur-md">Koleksi Terkini</span>
                <h3 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight mb-3">Game Selalu Update</h3>
                <p class="text-white/80 font-medium max-w-sm text-lg">EA FC 24, Tekken 8, dan rilisan terbaru siap dimainkan hari ini.</p>
            </div>
            
            <!-- Abstract decorative shapes instead of a broken SVG -->
            <div class="absolute right-0 bottom-0 translate-x-1/4 translate-y-1/4">
                <div class="w-64 h-64 border-[40px] border-white/10 rounded-full"></div>
            </div>
            <div class="absolute right-12 bottom-12">
                <div class="w-32 h-32 border-[20px] border-white/10 rounded-full"></div>
            </div>
        </div>

        <!-- Small Bento Cell 1 (4 cols) -->
        <div class="md:col-span-4 bg-white rounded-3xl border border-[#c2c6d6]/40 p-8 flex flex-col justify-center min-h-[240px]">
            <div class="w-12 h-12 bg-[#f0f3ff] text-[#0058be] rounded-xl flex items-center justify-center mb-6">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.25 2.25H9.75M12 2.25v20M5.25 4.5l13.5 13.5m0-13.5L5.25 18"/></svg>
            </div>
            <h3 class="text-xl font-bold text-[#111c2d] mb-2">No Stick Drifting</h3>
            <p class="text-[#585f67] font-medium">Stik selalu diservis rutin. Mabar makin presisi.</p>
        </div>

        <!-- Small Bento Cell 2 (4 cols) -->
        <div class="md:col-span-4 bg-white rounded-3xl border border-[#c2c6d6]/40 p-8 flex flex-col justify-center min-h-[240px]">
            <div class="w-12 h-12 bg-[#f0f3ff] text-[#0058be] rounded-xl flex items-center justify-center mb-6">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/></svg>
            </div>
            <h3 class="text-xl font-bold text-[#111c2d] mb-2">Ruangan AC</h3>
            <p class="text-[#585f67] font-medium">Sejuk maksimal, main berjam-jam tetep pw.</p>
        </div>

        <!-- Wide Bento Cell (8 cols) -->
        <div class="md:col-span-8 bg-[#111c2d] rounded-3xl p-8 sm:p-10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-8 relative overflow-hidden min-h-[240px]">
            <!-- Decorative gradient behind text -->
            <div class="absolute inset-0 bg-gradient-to-br from-[#0058be]/20 to-transparent pointer-events-none"></div>
            
            <div class="relative z-10">
                <h3 class="text-3xl font-extrabold text-white mb-3 tracking-tight">Lapar pas lagi asyik main?</h3>
                <p class="text-white/70 font-medium text-lg max-w-sm">Ada snack dan kopi yang siap diantar langsung ke mejamu.</p>
            </div>
            
            <div class="relative z-10 shrink-0">
                <a href="https://wa.me/6281234567890" target="_blank" class="inline-flex items-center gap-2 px-6 py-4 bg-white text-[#111c2d] font-bold rounded-xl hover:bg-[#f0f3ff] hover:text-[#0058be] transition-all shadow-lg shadow-white/5 font-inter">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                    Lihat Menu di WA
                </a>
            </div>
        </div>

    </div>
</section>

<!-- Cara Booking Section -->
<section id="cara-booking" class="mb-24 pt-16">
    <div class="mb-12 text-center flex flex-col items-center">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-[#111c2d] tracking-tight mb-3">Gak Perlu Ribet.</h2>
        <p class="text-[#585f67] font-medium text-lg">Booking online 100%, dari HP langsung mabar.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Step 1 -->
        <div class="bg-white p-8 rounded-3xl border border-[#c2c6d6]/40 relative overflow-hidden group hover:border-[#0058be]/30 transition-colors">
            <div class="absolute top-0 right-0 p-6 text-[100px] font-black text-[#f0f3ff] leading-none select-none group-hover:-translate-y-2 group-hover:scale-110 transition-transform duration-500">1</div>
            <div class="relative z-10">
                <div class="w-12 h-12 bg-[#0058be] text-white rounded-xl flex items-center justify-center mb-16 shadow-lg shadow-[#0058be]/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"/></svg>
                </div>
                <h3 class="text-xl font-bold text-[#111c2d] mb-2">Pilih Konsol</h3>
                <p class="text-[#585f67] font-medium leading-relaxed">Cek ketersediaan PS4 atau PS5 dan jadwal kosong secara real-time.</p>
            </div>
        </div>
        
        <!-- Step 2 -->
        <div class="bg-white p-8 rounded-3xl border border-[#c2c6d6]/40 relative overflow-hidden group hover:border-[#0058be]/30 transition-colors">
            <div class="absolute top-0 right-0 p-6 text-[100px] font-black text-[#f0f3ff] leading-none select-none group-hover:-translate-y-2 group-hover:scale-110 transition-transform duration-500">2</div>
            <div class="relative z-10">
                <div class="w-12 h-12 bg-[#0058be] text-white rounded-xl flex items-center justify-center mb-16 shadow-lg shadow-[#0058be]/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-[#111c2d] mb-2">Isi Data</h3>
                <p class="text-[#585f67] font-medium leading-relaxed">Masukkan nama dan WhatsApp. Tanpa perlu ribet bikin akun.</p>
            </div>
        </div>

        <!-- Step 3 -->
        <div class="bg-white p-8 rounded-3xl border border-[#c2c6d6]/40 relative overflow-hidden group hover:border-[#0058be]/30 transition-colors">
            <div class="absolute top-0 right-0 p-6 text-[100px] font-black text-[#f0f3ff] leading-none select-none group-hover:-translate-y-2 group-hover:scale-110 transition-transform duration-500">3</div>
            <div class="relative z-10">
                <div class="w-12 h-12 bg-[#0058be] text-white rounded-xl flex items-center justify-center mb-16 shadow-lg shadow-[#0058be]/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0zM11.25 15l3-3m0 0l-3-3m3 3H9"/></svg>
                </div>
                <h3 class="text-xl font-bold text-[#111c2d] mb-2">Bayar & Main</h3>
                <p class="text-[#585f67] font-medium leading-relaxed">Transfer sesuai tagihan, kirim bukti ke WA, dan unit langsung diamankan.</p>
            </div>
        </div>
    </div>
</section>

<!-- Daftar Unit Section -->
<section id="daftar-unit" class="mb-12 pt-16">
    <div class="mb-10 text-center flex flex-col items-center">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-[#111c2d] tracking-tight mb-3">Pilih Konsol & Main.</h2>
        <p class="text-[#585f67] font-medium text-lg max-w-xl">Cek jadwal real-time dan langsung amankan slotmu sekarang.</p>
    </div>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
        @foreach($units as $unit)
            <x-ps-unit-card :unit="$unit" />
        @endforeach
    </div>
</section>
@endsection
