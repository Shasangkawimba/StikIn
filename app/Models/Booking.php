<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'ps_unit_id',
        'customer_name',
        'customer_whatsapp',
        'date',
        'start_time',
        'duration_hours',
        'total_price',
        'status',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'duration_hours' => 'integer',
        'total_price' => 'integer',
        'status' => BookingStatus::class,
    ];

    public function psUnit(): BelongsTo
    {
        return $this->belongsTo(PsUnit::class);
    }
}
