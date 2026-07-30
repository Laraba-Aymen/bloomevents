<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeaderConfig extends Model
{
    protected $fillable = [
        'name', 'layout', 'design', 'logo', 'menuItems', 'actions', 'settings', 'isActive',
    ];
}
