<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'status',
        'current_step',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'current_step' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function responses(): HasMany
    {
        return $this->hasMany(ProjectResponse::class);
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(Revision::class)->orderBy('version_number', 'desc');
    }

    public function latestRevision()
    {
        return $this->hasOne(Revision::class)->latestOfMany('version_number');
    }
}
