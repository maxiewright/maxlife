<?php

namespace App\Models;

use App\Enums\GoalStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Goal extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'icon',
        'color',
        'status',
        'priority',
        'start_date',
        'target_date',
        'completed_at',
        'progress_percentage',
        'progress_type',
        'xp_reward',
        'is_featured',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'target_date' => 'date',
            'completed_at' => 'datetime',
            'progress_percentage' => 'integer',
            'xp_reward' => 'integer',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
            'status' => GoalStatus::class,
        ];
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', [GoalStatus::NotStarted->value, GoalStatus::InProgress->value]);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', GoalStatus::Completed->value);
    }

    public function scopeNotCompleted($query)
    {
        return $query->where('status', '!=', GoalStatus::Completed->value);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(GoalMilestone::class)->orderBy('sort_order');
    }

    public function protocols(): HasMany
    {
        return $this->hasMany(GoalProtocol::class)->orderBy('sort_order');
    }

    public function tasks(): BelongsToMany
    {
        return $this->belongsToMany(Task::class, 'goal_tasks')
            ->withPivot('milestone_id')
            ->withTimestamps();
    }

    public function routines(): BelongsToMany
    {
        return $this->belongsToMany(Routine::class, 'goal_routines')
            ->withPivot(['milestone_id', 'contribution_weight'])
            ->withTimestamps();
    }

    public function habits(): BelongsToMany
    {
        return $this->belongsToMany(Habit::class, 'goal_habits')
            ->withPivot(['milestone_id', 'contribution_weight'])
            ->withTimestamps();
    }
}
