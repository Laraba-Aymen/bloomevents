<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Decoration extends Model
{
    protected $fillable = [
        'name', 'description', 'price', 'category', 'event_type_id', 'isActive', 'sortOrder', 'image_url',
    ];

    public function eventType()
    {
        return $this->belongsTo(EventType::class);
    }

    public function decorationImages()
    {
        return $this->hasMany(DecorationImage::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
