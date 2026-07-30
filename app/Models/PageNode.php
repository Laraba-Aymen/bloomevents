<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageNode extends Model
{
    protected $fillable = [
        'page_id', 'parent_id', 'type', 'uuid', 'content', 'styles', 'width', 'sortOrder',
    ];

    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    public function parent()
    {
        return $this->belongsTo(PageNode::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(PageNode::class, 'parent_id');
    }
}
