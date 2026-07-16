@extends('layouts.app')
@section('title', 'Kelola Booking')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#111c2d] tracking-tight">Kelola Booking</h1>
        <p class="text-sm text-[#585f67] mt-1 font-medium">Pantau dan kelola semua transaksi penyewaan PlayStation.</p>
    </div>
    
    <div class="flex flex-wrap items-center gap-2">
        @php
            $statuses = [
                '' => 'Semua',
                'PENDING_PAYMENT' => 'Pending',
                'CONFIRMED' => 'Confirmed',
                'COMPLETED' => 'Selesai',
                'CANCELLED' => 'Batal'
            ];
            $currentStatus = request('status', '');
        @endphp
        
        @foreach($statuses as $value => $label)
            <a href="{{ route('admin.bookings.index', $value ? ['status' => $value] : []) }}" 
               class="px-3.5 py-1.5 rounded-lg text-xs font-bold font-inter transition-all {{ $currentStatus === $value ? 'bg-[#0058be] text-white shadow-[0_2px_8px_rgba(0,88,190,0.25)]' : 'bg-white border border-[#c2c6d6] text-[#585f67] hover:bg-[#f0f3ff] hover:text-[#0058be] hover:border-[#0058be] shadow-sm' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>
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

    <!-- Desktop Table -->
    <div class="hidden md:block overflow-x-auto min-h-[400px]">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#f9f9ff] border-b border-[#c2c6d6]/40 text-[11px] uppercase tracking-widest font-bold text-[#585f67] font-inter">
                    <th class="py-4 px-6 whitespace-nowrap">ID / Dibuat</th>
                    <th class="py-4 px-6 whitespace-nowrap">Pelanggan</th>
                    <th class="py-4 px-6 whitespace-nowrap">Jadwal & Unit</th>
                    <th class="py-4 px-6 whitespace-nowrap">Total</th>
                    <th class="py-4 px-6 whitespace-nowrap text-center">Status</th>
                    <th class="py-4 px-6 whitespace-nowrap text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#c2c6d6]/40">
                @forelse($bookings as $booking)
                <tr class="hover:bg-[#f0f3ff]/50 transition-colors group">
                    <td class="py-4 px-6 whitespace-nowrap">
                        <p class="font-bold text-[#111c2d] font-inter">#{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</p>
                        <p class="text-xs text-[#585f67] mt-0.5 font-medium">{{ $booking->created_at->format('d/m/Y H:i') }}</p>
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap">
                        <p class="font-bold text-[#111c2d]">{{ $booking->customer_name }}</p>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $booking->customer_whatsapp) }}" target="_blank" class="inline-flex items-center gap-1 text-xs text-[#0058be] hover:text-[#004395] font-inter font-semibold mt-0.5 transition-colors">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824z"/></svg>
                            {{ $booking->customer_whatsapp }}
                        </a>
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap">
                        <p class="font-bold text-[#111c2d]">{{ $booking->psUnit->name }} <span class="text-[#585f67] font-normal text-xs ml-1">({{ $booking->duration_hours }} Jam)</span></p>
                        <p class="text-xs font-semibold text-[#0058be] mt-0.5 font-inter">
                            {{ \Carbon\Carbon::parse($booking->date)->format('d M Y') }}, {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}
                        </p>
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap">
                        <p class="font-bold text-[#111c2d] font-inter">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</p>
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap text-center">
                        <x-status-badge :status="$booking->status" />
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap text-right">
                        <div class="flex items-center justify-end gap-2">
                            @if($booking->status->value === 'PENDING_PAYMENT')
                                <form action="{{ route('admin.bookings.confirm', $booking) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="p-2 bg-[#22C55E]/10 text-[#166534] rounded-lg hover:bg-[#22C55E]/20 transition-colors border border-[#22C55E]/20" title="Konfirmasi Pembayaran">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                    </button>
                                </form>
                            @endif

                            @if($booking->status->value === 'CONFIRMED')
                                <form action="{{ route('admin.bookings.complete', $booking) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="p-2 bg-[#64748B]/10 text-[#334155] rounded-lg hover:bg-[#64748B]/20 transition-colors border border-[#64748B]/20" title="Tandai Selesai Main">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </button>
                                </form>
                            @endif

                            @if(in_array($booking->status->value, ['PENDING_PAYMENT', 'CONFIRMED']))
                                <form action="{{ route('admin.bookings.cancel', $booking) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin membatalkan booking ini?');">
                                    @csrf
                                    <button type="submit" class="p-2 bg-[#EF4444]/10 text-[#991B1B] rounded-lg hover:bg-[#EF4444]/20 transition-colors border border-[#EF4444]/20" title="Batalkan Booking">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </form>
                            @endif
                            
                            @if(in_array($booking->status->value, ['COMPLETED', 'CANCELLED']))
                                <span class="text-[11px] font-bold text-[#c2c6d6] uppercase tracking-widest font-inter">—</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-16 px-6 text-center text-[#585f67]">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-[#f0f3ff] mb-4">
                            <svg class="w-8 h-8 text-[#0058be]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <p class="font-bold text-[#111c2d] mb-1">Tidak ada data</p>
                        <p class="font-medium text-sm">Tidak ditemukan data booking dengan status tersebut.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Mobile Cards -->
    <div class="md:hidden divide-y divide-[#c2c6d6]/40">
        @forelse($bookings as $booking)
        <div class="p-5 hover:bg-[#f0f3ff]/50 transition-colors">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <p class="font-bold text-[#111c2d] font-inter">#{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</p>
                    <p class="text-[10px] text-[#585f67] font-medium">{{ $booking->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <x-status-badge :status="$booking->status" />
            </div>
            
            <div class="bg-[#f9f9ff] rounded-xl p-3 mb-3 border border-[#c2c6d6]/30">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs text-[#585f67] mb-1 font-medium">Pelanggan</p>
                        <p class="font-bold text-[#111c2d] text-sm">{{ $booking->customer_name }}</p>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $booking->customer_whatsapp) }}" target="_blank" class="inline-flex items-center gap-1 text-xs text-[#0058be] hover:text-[#004395] font-inter font-semibold mt-0.5 transition-colors">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824z"/></svg>
                            {{ $booking->customer_whatsapp }}
                        </a>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-[#585f67] mb-1 font-medium">Total</p>
                        <p class="font-bold text-[#111c2d] font-inter text-sm">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="font-bold text-[#111c2d] text-sm">{{ $booking->psUnit->name }} <span class="text-[#585f67] font-normal text-xs ml-1">({{ $booking->duration_hours }} Jam)</span></p>
                    <p class="text-xs font-semibold text-[#0058be] mt-0.5 font-inter">
                        {{ \Carbon\Carbon::parse($booking->date)->format('d M Y') }}, {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}
                    </p>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="flex items-center gap-2 pt-3 border-t border-[#c2c6d6]/30">
                @if($booking->status->value === 'PENDING_PAYMENT')
                    <form action="{{ route('admin.bookings.confirm', $booking) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full py-2 bg-[#22C55E]/10 text-[#166534] rounded-lg hover:bg-[#22C55E]/20 transition-colors border border-[#22C55E]/20 text-xs font-bold font-inter flex justify-center items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            Konfirmasi
                        </button>
                    </form>
                @endif

                @if($booking->status->value === 'CONFIRMED')
                    <form action="{{ route('admin.bookings.complete', $booking) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full py-2 bg-[#64748B]/10 text-[#334155] rounded-lg hover:bg-[#64748B]/20 transition-colors border border-[#64748B]/20 text-xs font-bold font-inter flex justify-center items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Selesai Main
                        </button>
                    </form>
                @endif

                @if(in_array($booking->status->value, ['PENDING_PAYMENT', 'CONFIRMED']))
                    <form action="{{ route('admin.bookings.cancel', $booking) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin membatalkan booking ini?');">
                        @csrf
                        <button type="submit" class="w-full py-2 bg-[#EF4444]/10 text-[#991B1B] rounded-lg hover:bg-[#EF4444]/20 transition-colors border border-[#EF4444]/20 text-xs font-bold font-inter flex justify-center items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            Batal
                        </button>
                    </form>
                @endif
                
                @if(in_array($booking->status->value, ['COMPLETED', 'CANCELLED']))
                    <div class="w-full py-2 text-center text-xs font-bold text-[#c2c6d6] uppercase tracking-widest font-inter">
                        Tidak Ada Aksi
                    </div>
                @endif
            </div>
        </div>
        @empty
        <div class="py-16 px-6 text-center text-[#585f67]">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-[#f0f3ff] mb-4">
                <svg class="w-8 h-8 text-[#0058be]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <p class="font-bold text-[#111c2d] mb-1">Tidak ada data</p>
            <p class="font-medium text-sm">Tidak ditemukan data booking dengan status tersebut.</p>
        </div>
        @endforelse
    </div>
    
    @if($bookings->hasPages())
    <div class="p-4 border-t border-[#c2c6d6]/40 bg-white">
        {{ $bookings->links() }}
    </div>
    @endif
</div>
@endsection
