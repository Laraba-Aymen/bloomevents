<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = [
        'description', 'amount', 'category', 'date', 'admin_id', 'notes', 'booking_id',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
