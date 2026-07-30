<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComponentDefinition extends Model
{
    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'name', 'nameAr', 'icon', 'category', 'schema', 'preview', 'isSystem',
    ];
}
