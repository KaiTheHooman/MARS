<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'booking_id',
        'transaction_ref',
        'payment_method',
        'amount_paid',
        'status',
        'paid_at',
        'refunded_at',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}