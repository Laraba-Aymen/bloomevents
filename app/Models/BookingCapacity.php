<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingCapacity extends Model
{
    protected $fillable = [
        'date', 'admin_id', 'max_bookings', 'morning', 'afternoon', 'evening', 'isClosed',
    ];

    public function scopeForDate($query, $date)
    {
        return $query->whereDate('date', $date);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
}
