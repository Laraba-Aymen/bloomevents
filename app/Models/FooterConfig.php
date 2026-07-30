<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FooterConfig extends Model
{
    protected $fillable = [
        'name', 'design', 'columns', 'bottom', 'isActive',
    ];
}
