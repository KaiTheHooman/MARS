<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $table = 'equipment';

    protected $fillable = [
        'name',
        'rate_per_day',
        'available_stock',
        'is_active',
    ];

    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_equipment')
            ->withPivot('quantity', 'rate_at_booking', 'subtotal');
    }
}