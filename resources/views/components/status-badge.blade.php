@props(['status'])

@php
    $statusValue = $status instanceof \UnitEnum ? $status->value : $status;

    $classes = match($statusValue) {
        'CONFIRMED' => 'bg-[#22C55E]/15 text-[#166534] border border-[#22C55E]/20',
        'PENDING_PAYMENT' => 'bg-[#F59E0B]/15 text-[#92400E] border border-[#F59E0B]/20',
        'CANCELLED' => 'bg-[#EF4444]/15 text-[#991B1B] border border-[#EF4444]/20',
        'COMPLETED' => 'bg-[#64748B]/15 text-[#334155] border border-[#64748B]/20',
        default => 'bg-[#64748B]/15 text-[#334155] border border-[#64748B]/20',
    };

    $labels = [
        'CONFIRMED' => 'Confirmed',
        'PENDING_PAYMENT' => 'Pending',
        'CANCELLED' => 'Cancelled',
        'COMPLETED' => 'Completed',
    ];
@endphp

<span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-widest font-inter {{ $classes }}">
    {{ $labels[$statusValue] ?? $statusValue }}
</span>
