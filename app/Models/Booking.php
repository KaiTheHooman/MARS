<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'booking_ref',
        'user_id',
        'full_name',
        'nric',
        'contact_number',
        'booking_for',
        'org_name',
        'event_purpose',
        'estimated_pax',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'total_days',
        'venue_subtotal',
        'equipment_subtotal',
        'is_member_discount',
        'discount_rate_applied',
        'discount_amount',
        'total_amount',
        'agreed_terms',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_member_discount' => 'boolean',
        'agreed_terms' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function equipment()
    {
        return $this->belongsToMany(Equipment::class, 'booking_equipment')
            ->withPivot('quantity', 'rate_at_booking', 'subtotal');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}