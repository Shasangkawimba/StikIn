<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PsUnit extends Model
{
    protected $fillable = ['name', 'type', 'price_per_hour', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
        'price_per_hour' => 'integer',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
