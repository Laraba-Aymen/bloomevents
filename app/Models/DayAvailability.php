<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DayAvailability extends Model
{
    protected $fillable = [
        'dayOfWeek', 'maxBookings', 'isActive',
    ];
}
