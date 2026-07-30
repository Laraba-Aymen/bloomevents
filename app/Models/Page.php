<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'slug', 'title', 'titleAr', 'status', 'version', 'customCss', 'customJs', 'seo', 'author_id',
    ];

    public function pageSections()
    {
        return $this->hasMany(PageSection::class)->onDelete('cascade');
    }

    public function pageNodes()
    {
        return $this->hasMany(PageNode::class)->onDelete('cascade');
    }

    public function pageVersions()
    {
        return $this->hasMany(PageVersion::class)->onDelete('cascade');
    }

    public function author()
    {
        return $this->belongsTo(Admin::class, 'author_id');
    }
}
