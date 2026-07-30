<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SectionTemplate extends Model
{
    protected $fillable = [
        'name', 'nameAr', 'component_id', 'props', 'styles', 'thumbnail', 'category',
    ];
}
