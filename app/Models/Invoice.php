<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'invoiceNumber', 'booking_id', 'payment_id', 'customerName', 'customerPhone',
        'amount', 'paidAmount', 'budget', 'eventType', 'eventDate', 'wilaya',
        'commune', 'status', 'qrCode', 'pdfUrl', 'dueDate',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }
}
