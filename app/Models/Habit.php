<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Habit extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'icon',
        'color',
        'frequency_type',
        'frequency_target',
        'frequency_days',
        'reminder_time',
        'current_streak',
        'longest_streak',
        'xp_value',
        'is_positive',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'frequency_target' => 'integer',
        'frequency_days' => 'array',
        'reminder_time' => 'datetime:H:i',
        'current_streak' => 'integer',
        'longest_streak' => 'integer',
        'xp_value' => 'integer',
        'is_positive' => 'boolean',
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

    public function logs(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(HabitLog::class);
    }

    public function goals(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Goal::class, 'goal_habits')
            ->withPivot(['milestone_id', 'contribution_weight']);
    }
}
