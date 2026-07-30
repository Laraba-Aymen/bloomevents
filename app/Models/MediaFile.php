<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MediaFile extends Model
{
    protected $fillable = [
        'filename', 'url', 'mimeType', 'size', 'folder', 'alt', 'tags',
    ];
}
