<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DecorationImage extends Model
{
    protected $fillable = [
        'decoration_id', 'url', 'isPrimary',
    ];

    public function decoration()
    {
        return $this->belongsTo(Decoration::class);
    }
}
