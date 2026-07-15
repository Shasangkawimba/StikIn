<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <title>StikIn - Rental PlayStation</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        
        /* Playful Offset Shadow for Buttons/Cards */
        .brutal-shadow {
            box-shadow: 4px 4px 0px 0px rgba(191, 219, 254, 1);
            transition: all 0.2s ease;
        }
        .brutal-shadow:hover {
            box-shadow: 6px 6px 0px 0px rgba(96, 165, 250, 1);
            transform: translate(-2px, -2px);
        }
        .brutal-shadow:active {
            box-shadow: 0px 0px 0px 0px rgba(96, 165, 250, 1);
            transform: translate(4px, 4px);
        }
    </style>
</head>
<body class="bg-[#F8FAFC] text-[#1E293B] antialiased min-h-[100dvh] flex flex-col selection:bg-blue-200 selection:text-blue-900" x-data="{ mobileMenuOpen: false }">

    <!-- Unified Navigation Bar -->
    <header class="sticky top-0 z-50 w-full bg-white/90 backdrop-blur-lg border-b-2 border-blue-100">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-16 sm:h-20 flex items-center justify-between">
                <!-- Logo -->
                <a href="/" class="flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-[14px] bg-blue-500 text-white flex items-center justify-center brutal-shadow">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="text-2xl font-extrabold tracking-tight text-[#1E293B]">StikIn.</span>
                </a>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex items-center gap-8">
                    @if(request()->is('admin*'))
                        <a href="{{ route('admin.dashboard') }}" class="text-base font-bold {{ request()->routeIs('admin.dashboard') ? 'text-blue-600' : 'text-slate-500 hover:text-blue-500' }} transition-colors">Ikhtisar</a>
                        <a href="{{ route('admin.bookings.index') }}" class="text-base font-bold {{ request()->routeIs('admin.bookings.index') ? 'text-blue-600' : 'text-slate-500 hover:text-blue-500' }} transition-colors">Kelola Booking</a>
                        <a href="{{ route('admin.units.index') }}" class="text-base font-bold {{ request()->routeIs('admin.units.index') ? 'text-blue-600' : 'text-slate-500 hover:text-blue-500' }} transition-colors">Unit PS</a>
                    @else
                        <a href="{{ route('booking.units') }}" class="text-base font-bold {{ request()->routeIs('booking.units') ? 'text-blue-600' : 'text-slate-500 hover:text-blue-500' }} transition-colors">Daftar Rental</a>
                        <a href="#" class="text-base font-bold text-slate-500 hover:text-blue-500 transition-colors">Cara Pesan</a>
                    @endif
                </nav>

                <!-- Actions -->
                <div class="flex items-center gap-4">
                    @if(request()->is('admin*') && !request()->routeIs('login'))
                        <div class="hidden sm:flex items-center gap-4 pl-6 border-l-2 border-slate-100">
                            <span class="text-sm font-bold text-slate-500">Admin Utama</span>
                            <a href="{{ route('login') }}" class="w-10 h-10 rounded-full bg-red-50 flex items-center justify-center text-red-500 hover:bg-red-100 transition-colors cursor-pointer" title="Keluar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            </a>
                        </div>
                    @else
                        <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex px-6 py-3 bg-blue-50 text-blue-700 text-sm font-extrabold rounded-[14px] hover:bg-blue-100 transition-colors">
                            Login Admin
                        </a>
                    @endif
                    
                    <!-- Mobile Menu Button -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden w-12 h-12 flex items-center justify-center text-[#1E293B] bg-blue-50 rounded-xl hover:bg-blue-100 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="!mobileMenuOpen"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="mobileMenuOpen" style="display: none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile Menu Panel -->
        <div class="md:hidden border-t-2 border-blue-100 bg-white" x-show="mobileMenuOpen" x-collapse x-cloak>
            <div class="px-4 pt-4 pb-6 space-y-2">
                @if(request()->is('admin*'))
                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3.5 rounded-xl font-bold {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-700' : 'text-slate-600' }}">Ikhtisar Dashboard</a>
                    <a href="{{ route('admin.bookings.index') }}" class="block px-4 py-3.5 rounded-xl font-bold {{ request()->routeIs('admin.bookings.index') ? 'bg-blue-50 text-blue-700' : 'text-slate-600' }}">Kelola Booking</a>
                    <a href="{{ route('admin.units.index') }}" class="block px-4 py-3.5 rounded-xl font-bold {{ request()->routeIs('admin.units.index') ? 'bg-blue-50 text-blue-700' : 'text-slate-600' }}">Daftar Unit PS</a>
                    @if(!request()->routeIs('login'))
                        <div class="border-t-2 border-slate-100 mt-4 pt-4">
                            <a href="{{ route('login') }}" class="block px-4 py-3.5 rounded-xl font-bold text-red-600 bg-red-50 hover:bg-red-100">Keluar (Logout)</a>
                        </div>
                    @endif
                @else
                    <a href="{{ route('booking.units') }}" class="block px-4 py-3.5 rounded-xl font-bold {{ request()->routeIs('booking.units') ? 'bg-blue-50 text-blue-700' : 'text-slate-600' }}">Daftar Rental</a>
                    <a href="#" class="block px-4 py-3.5 rounded-xl font-bold text-slate-600">Cara Pesan</a>
                    <div class="border-t-2 border-slate-100 mt-4 pt-4">
                        <a href="{{ route('admin.dashboard') }}" class="flex justify-center px-6 py-4 bg-blue-100 text-blue-800 font-extrabold rounded-xl">Login Admin</a>
                    </div>
                @endif
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        @yield('content')
    </main>
    
    <footer class="py-10 text-center border-t-2 border-slate-100 bg-white mt-auto">
        <p class="text-sm font-bold text-slate-400">&copy; {{ date('Y') }} StikIn Rental PlayStation.</p>
    </footer>
</body>
</html>
