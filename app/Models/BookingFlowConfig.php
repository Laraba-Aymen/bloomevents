<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingFlowConfig extends Model
{
    protected $fillable = [
        'name', 'steps', 'fields', 'design', 'isActive',
    ];
}
