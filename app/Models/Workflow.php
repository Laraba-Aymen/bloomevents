<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workflow extends Model
{
    protected $fillable = [
        'name', 'nameAr', 'trigger', 'conditions', 'isActive',
    ];

    public function workflowSteps()
    {
        return $this->hasMany(WorkflowStep::class)->onDelete('cascade');
    }
}
