<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DashboardConfig extends Model
{
    protected $fillable = [
        'role', 'admin_id', 'layout', 'settings',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
}
