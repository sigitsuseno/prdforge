<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AIProvider extends Model
{
    protected $table = 'ai_providers';

    protected $fillable = [
        'name',
        'driver',
        'api_key',
        'default_model',
        'is_active',
        'settings',
    ];

    protected $casts = [
        'api_key' => 'encrypted',
        'settings' => 'array',
        'is_active' => 'boolean',
    ];
}
