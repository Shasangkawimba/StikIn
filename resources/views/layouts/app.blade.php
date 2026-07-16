<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <title>@yield('title', 'StikIn') - Rental PlayStation</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-inter { font-family: 'Inter', sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-[#f9f9ff] text-[#111c2d] antialiased min-h-[100dvh] flex flex-col selection:bg-[#0058be]/20 selection:text-[#0058be]" 
      x-data="{ 
          mobileMenuOpen: false, 
          activeSection: '',
          init() {
              const observer = new IntersectionObserver((entries) => {
                  entries.forEach(entry => {
                      if (entry.isIntersecting) {
                          this.activeSection = entry.target.id;
                      }
                  });
              }, { rootMargin: '-20% 0px -60% 0px', threshold: 0 });
              
              setTimeout(() => {
                  ['fasilitas', 'cara-booking', 'daftar-unit'].forEach(id => {
                      const el = document.getElementById(id);
                      if (el) observer.observe(el);
                  });
              }, 100);
          }
      }">

    <header class="sticky top-0 z-50 w-full bg-[#f9f9ff]/90 backdrop-blur-xl border-b border-[#c2c6d6]/60 transition-all">
        <div class="max-w-[1200px] mx-auto px-5 sm:px-6 lg:px-8">
            <div class="h-16 flex items-center justify-between relative">
                <!-- Logo -->
                <div class="flex-1 flex items-center">
                    <a href="/" class="flex items-center gap-2.5 group w-fit">
                        <div class="w-9 h-9 rounded-lg bg-[#0058be] text-white flex items-center justify-center shadow-[0_4px_12px_rgba(0,88,190,0.25)] group-hover:shadow-[0_4px_16px_rgba(0,88,190,0.35)] transition-shadow">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.347a1.125 1.125 0 010 1.972l-11.54 6.347a1.125 1.125 0 01-1.667-.986V5.653z"/></svg>
                        </div>
                        <span class="text-lg font-bold text-[#111c2d] tracking-tight">StikIn.</span>
                    </a>
                </div>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex items-center justify-center gap-1.5 font-inter">
                    @if(request()->is('admin*'))
                        <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-2 text-sm font-semibold rounded-lg {{ request()->routeIs('admin.dashboard') ? 'text-[#0058be] bg-[#0058be]/10' : 'text-[#424754] hover:text-[#0058be] hover:bg-[#f0f3ff]' }} transition-all">Summary</a>
                        <a href="{{ route('admin.bookings.index') }}" class="px-3.5 py-2 text-sm font-semibold rounded-lg {{ request()->routeIs('admin.bookings.index') ? 'text-[#0058be] bg-[#0058be]/10' : 'text-[#424754] hover:text-[#0058be] hover:bg-[#f0f3ff]' }} transition-all">Booking</a>
                        <a href="{{ route('admin.units.index') }}" class="px-3.5 py-2 text-sm font-semibold rounded-lg {{ request()->routeIs('admin.units.*') ? 'text-[#0058be] bg-[#0058be]/10' : 'text-[#424754] hover:text-[#0058be] hover:bg-[#f0f3ff]' }} transition-all">Unit PS</a>
                    @else
                        @if(request()->routeIs('booking.units'))
                            <a href="#fasilitas" :class="activeSection === 'fasilitas' ? 'text-[#0058be] bg-[#0058be]/10' : 'text-[#424754] hover:text-[#0058be] hover:bg-[#f0f3ff]'" class="px-3.5 py-2 text-sm font-semibold rounded-lg transition-all">Fasilitas</a>
                            <a href="#cara-booking" :class="activeSection === 'cara-booking' ? 'text-[#0058be] bg-[#0058be]/10' : 'text-[#424754] hover:text-[#0058be] hover:bg-[#f0f3ff]'" class="px-3.5 py-2 text-sm font-semibold rounded-lg transition-all">Cara Booking</a>
                            <a href="#daftar-unit" :class="activeSection === 'daftar-unit' ? 'text-[#0058be] bg-[#0058be]/10' : 'text-[#424754] hover:text-[#0058be] hover:bg-[#f0f3ff]'" class="px-3.5 py-2 text-sm font-semibold rounded-lg transition-all">Pilih Konsol</a>
                        @else
                            <a href="{{ route('booking.units') }}" class="px-3.5 py-2 text-sm font-semibold rounded-lg text-[#424754] hover:text-[#0058be] hover:bg-[#f0f3ff] transition-all">Daftar Rental</a>
                        @endif
                    @endif
                </nav>

                <!-- Actions -->
                <div class="flex-1 flex items-center justify-end gap-3">
                    @if(!auth()->check() && !request()->routeIs('login'))
                        <a href="https://wa.me/6281234567890" target="_blank" class="hidden sm:flex items-center gap-2 text-xs font-semibold text-[#111c2d] bg-white border border-[#c2c6d6] px-3.5 py-2 rounded-lg hover:bg-[#f0f3ff] hover:text-[#0058be] hover:border-[#0058be] transition-all font-inter shadow-[0_2px_4px_rgba(30,41,59,0.02)] group">
                            <svg class="w-4 h-4 text-[#25D366] group-hover:text-[#0058be] transition-colors" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                            Hubungi Admin
                        </a>
                    @endif
                    @if(request()->is('admin*') && !request()->routeIs('login'))
                        <div class="hidden sm:flex items-center gap-3 pl-4 border-l border-[#c2c6d6]/60">
                            <span class="text-xs font-semibold text-[#585f67] font-inter">Admin</span>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-8 h-8 rounded-lg bg-white border border-[#c2c6d6] flex items-center justify-center text-[#585f67] hover:text-[#ba1a1a] hover:border-[#ba1a1a]/30 hover:bg-[#ffdad6]/50 transition-all cursor-pointer shadow-sm" title="Keluar">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/></svg>
                                </button>
                            </form>
                        </div>
                    @elseif(auth()->check() && !request()->routeIs('login'))
                        <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex px-4 py-2 bg-[#0058be] text-white text-xs font-bold font-inter rounded-lg hover:bg-[#004395] transition-all shadow-[0_2px_4px_rgba(30,41,59,0.02)]">
                            Admin Dashboard
                        </a>
                    @endif

                    <!-- Mobile Menu Button -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden w-9 h-9 flex items-center justify-center text-[#424754] hover:bg-[#f0f3ff] hover:text-[#0058be] rounded-lg transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" x-show="!mobileMenuOpen"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" x-show="mobileMenuOpen" style="display: none;"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Panel -->
        <div class="md:hidden border-t border-[#c2c6d6]/60 bg-[#f9f9ff]/95 backdrop-blur-xl font-inter" x-show="mobileMenuOpen" x-collapse x-cloak>
            <div class="px-5 pt-3 pb-4 space-y-1">
                @if(request()->is('admin*'))
                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 rounded-xl font-semibold text-sm {{ request()->routeIs('admin.dashboard') ? 'bg-[#0058be]/10 text-[#0058be]' : 'text-[#424754]' }}">Summary</a>
                    <a href="{{ route('admin.bookings.index') }}" class="block px-4 py-3 rounded-xl font-semibold text-sm {{ request()->routeIs('admin.bookings.index') ? 'bg-[#0058be]/10 text-[#0058be]' : 'text-[#424754]' }}">Booking</a>
                    <a href="{{ route('admin.units.index') }}" class="block px-4 py-3 rounded-xl font-semibold text-sm {{ request()->routeIs('admin.units.*') ? 'bg-[#0058be]/10 text-[#0058be]' : 'text-[#424754]' }}">Unit PS</a>
                    @if(!request()->routeIs('login'))
                        <div class="border-t border-[#c2c6d6]/60 mt-3 pt-3">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-3 rounded-xl font-semibold text-sm text-[#ba1a1a] hover:bg-[#ffdad6]/30">Keluar</button>
                            </form>
                        </div>
                    @endif
                @else
                    @if(request()->routeIs('booking.units'))
                        <a href="#fasilitas" @click="mobileMenuOpen = false" :class="activeSection === 'fasilitas' ? 'bg-[#0058be]/10 text-[#0058be]' : 'text-[#424754]'" class="block px-4 py-3 rounded-xl font-semibold text-sm">Fasilitas</a>
                        <a href="#cara-booking" @click="mobileMenuOpen = false" :class="activeSection === 'cara-booking' ? 'bg-[#0058be]/10 text-[#0058be]' : 'text-[#424754]'" class="block px-4 py-3 rounded-xl font-semibold text-sm">Cara Booking</a>
                        <a href="#daftar-unit" @click="mobileMenuOpen = false" :class="activeSection === 'daftar-unit' ? 'bg-[#0058be]/10 text-[#0058be]' : 'text-[#424754]'" class="block px-4 py-3 rounded-xl font-semibold text-sm">Pilih Konsol</a>
                    @else
                        <a href="{{ route('booking.units') }}" class="block px-4 py-3 rounded-xl font-semibold text-sm text-[#424754]">Daftar Rental</a>
                    @endif
                    
                    @if(auth()->check() && !request()->routeIs('login'))
                        <div class="border-t border-[#c2c6d6]/60 mt-3 pt-3">
                            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 rounded-xl font-semibold text-sm text-white bg-[#0058be] hover:bg-[#004395] text-center shadow-sm transition-all">Admin Dashboard</a>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </header>

    <main class="flex-grow w-full max-w-[1200px] mx-auto px-5 sm:px-6 lg:px-8 py-8 sm:py-12">
        @yield('content')
    </main>

    <footer class="py-10 text-center border-t border-[#c2c6d6]/40 mt-auto">
        <p class="text-xs font-semibold text-[#585f67] font-inter">&copy; {{ date('Y') }} StikIn. All rights reserved.</p>
    </footer>
</body>
</html>
