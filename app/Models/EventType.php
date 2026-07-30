<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventType extends Model
{
    protected $fillable = [
        'nameAr', 'nameFr', 'nameEn', 'slug', 'icon', 'description', 'basePrice', 'isActive', 'sortOrder',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function decorations()
    {
        return $this->hasMany(Decoration::class);
    }
}
