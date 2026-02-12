<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkoutType extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'icon',
        'default_xp',
        'is_default',
        'sort_order',
    ];

    protected $casts = [
        'default_xp' => 'integer',
        'is_default' => 'boolean',
        'sort_order' => 'integer',
    ];
}
