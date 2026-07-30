<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormDefinition extends Model
{
    protected $fillable = [
        'name', 'nameAr', 'slug', 'fields', 'design', 'emailNotify', 'redirectUrl', 'isActive',
    ];

    public function formEntries()
    {
        return $this->hasMany(FormEntry::class)->onDelete('cascade');
    }
}
