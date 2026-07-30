<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    protected $fillable = [
        'booking_id', 'contractNumber', 'content', 'customerName', 'customerPhone',
        'totalAmount', 'advanceAmount', 'cancellationPolicy', 'signatureImage', 'signedAt',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
