@extends('layouts.app')
@section('title', 'Login Admin')

@section('content')
<div class="flex items-center justify-center min-h-[70vh]">
    <div class="w-full max-w-md">
        
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-[#111c2d] tracking-tight mb-2">Login Admin</h1>
            <p class="text-[#585f67] font-medium text-sm">Masuk untuk mengelola booking dan unit PS.</p>
        </div>

        <div class="bg-white rounded-[24px] shadow-[0_4px_20px_rgba(30,41,59,0.03)] border border-[#c2c6d6]/40 p-8">
            @if($errors->any())
            <div class="mb-6 bg-[#ffdad6]/50 border border-[#ba1a1a]/20 rounded-xl p-4 flex items-start">
                <svg class="h-5 w-5 text-[#ba1a1a] mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                <div class="ml-3">
                    <p class="text-sm font-bold text-[#93000a]">{{ $errors->first() }}</p>
                </div>
            </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-[13px] font-bold text-[#424754] mb-2 font-inter uppercase tracking-wide">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                        class="w-full px-4 py-3.5 rounded-[12px] bg-white border border-[#c2c6d6] text-[#111c2d] placeholder:text-[#585f67]/60 focus:border-[#0058be] focus:ring-[3px] focus:ring-[#0058be]/15 outline-none transition-all text-base font-semibold shadow-sm"
                        placeholder="admin@stikin.com">
                </div>

                <div>
                    <label for="password" class="block text-[13px] font-bold text-[#424754] mb-2 font-inter uppercase tracking-wide">Password</label>
                    <input type="password" name="password" id="password" required
                        class="w-full px-4 py-3.5 rounded-[12px] bg-white border border-[#c2c6d6] text-[#111c2d] placeholder:text-[#585f67]/60 focus:border-[#0058be] focus:ring-[3px] focus:ring-[#0058be]/15 outline-none transition-all text-base font-semibold shadow-sm"
                        placeholder="••••••••">
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3.5 px-6 bg-[#0058be] text-white font-bold rounded-xl hover:bg-[#004395] active:scale-[0.98] transition-all shadow-[0_4px_12px_rgba(0,88,190,0.25)] text-sm font-inter">
                        Masuk Dashboard
                    </button>
                </div>
            </form>
        </div>
        
    </div>
</div>
@endsection
