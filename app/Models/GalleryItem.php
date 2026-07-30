<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    protected $fillable = [
        'title', 'description', 'imageUrl', 'category', 'isVideo', 'videoUrl',
        'isBeforeAfter', 'beforeImage', 'afterImage', 'isPopular',
    ];
}
