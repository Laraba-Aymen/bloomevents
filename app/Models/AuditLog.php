<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = [
        'action', 'entity', 'entity_id', 'admin_id', 'details',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
}
