<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageSection extends Model
{
    protected $fillable = [
        'page_id', 'component_id', 'uuid', 'parent_id', 'sortOrder', 'props',
        'styles', 'animation', 'visibility', 'customCss', 'customJs',
        'isReusable', 'reusable_id',
    ];

    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    public function parent()
    {
        return $this->belongsTo(PageSection::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(PageSection::class, 'parent_id');
    }
}
