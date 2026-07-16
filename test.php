<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$bookings = App\Models\Booking::all();
            
echo "ALL BOOKINGS:\n";
foreach($bookings as $b) {
    echo $b->id . " - " . $b->status->value . " - " . $b->start_time . " - " . $b->duration_hours . " - " . $b->date . "\n";
}

$bookings2 = App\Models\Booking::where('ps_unit_id', 1)
            ->whereDate('date', '2026-07-16')
            ->whereIn('status', [\App\Enums\BookingStatus::PENDING_PAYMENT, \App\Enums\BookingStatus::CONFIRMED])
            ->get();
            
echo "ACTIVE BOOKINGS:\n";
foreach($bookings2 as $b) {
    echo $b->id . " - " . $b->status->value . " - " . $b->start_time . " - " . $b->duration_hours . "\n";
}
