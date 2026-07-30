<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormEntry extends Model
{
    protected $fillable = [
        'form_id', 'data', 'meta',
    ];

    public function formDefinition()
    {
        return $this->belongsTo(FormDefinition::class, 'form_id');
    }
}
