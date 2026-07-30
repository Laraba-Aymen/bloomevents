<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingModification extends Model
{
    protected $fillable = [
        'booking_id', 'customer_id', 'requestType', 'details', 'status', 'adminResponse',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
