<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Revision extends Model
{
    protected $fillable = [
        'project_id',
        'version_number',
        'content',
        'feedback',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
