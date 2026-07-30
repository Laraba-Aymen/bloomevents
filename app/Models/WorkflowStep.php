<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkflowStep extends Model
{
    protected $fillable = [
        'workflow_id', 'stepOrder', 'action', 'config',
    ];

    public function workflow()
    {
        return $this->belongsTo(Workflow::class);
    }
}
