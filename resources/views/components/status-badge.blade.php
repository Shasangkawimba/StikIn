@props(['status'])

@php
    $classes = match($status) {
        'CONFIRMED' => 'bg-green-100 text-green-700',
        'PENDING_PAYMENT' => 'bg-amber-100 text-amber-700',
        'CANCELLED' => 'bg-red-100 text-red-700',
        'COMPLETED' => 'bg-slate-100 text-slate-700',
        default => 'bg-slate-100 text-slate-700',
    };
    
    $labels = [
        'CONFIRMED' => 'Confirmed',
        'PENDING_PAYMENT' => 'Pending Payment',
        'CANCELLED' => 'Cancelled',
        'COMPLETED' => 'Completed',
    ];
@endphp

<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $classes }}">
    {{ $labels[$status] ?? $status }}
</span>
