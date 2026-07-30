<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeSection extends Model
{
    protected $fillable = [
        'section_key', 'title', 'subtitle', 'content', 'image',
        'additional_images', 'button_text', 'button_url',
        'is_active', 'sort_order', 'settings',
    ];

    protected $casts = [
        'additional_images' => 'array',
        'settings' => 'array',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
