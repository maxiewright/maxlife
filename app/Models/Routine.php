<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Routine extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'icon',
        'time_of_day',
        'days_of_week',
        'reminder_time',
        'xp_value',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'days_of_week' => 'array',
        'reminder_time' => 'datetime:H:i',
        'xp_value' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function completions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(RoutineCompletion::class);
    }

    public function goals(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Goal::class, 'goal_routines')
            ->withPivot(['milestone_id', 'contribution_weight']);
    }
}
