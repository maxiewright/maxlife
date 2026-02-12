<?php

namespace App\Models;

use App\Enums\TaskStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'priority',
        'status',
        'due_date',
        'due_time',
        'estimated_minutes',
        'actual_minutes',
        'xp_value',
        'completed_at',
        'category_id',
        'goal_id',
        'milestone_id',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'due_time' => 'datetime:H:i',
            'estimated_minutes' => 'integer',
            'actual_minutes' => 'integer',
            'xp_value' => 'integer',
            'completed_at' => 'datetime',
            'sort_order' => 'integer',
            'status' => TaskStatus::class,
        ];
    }

    public function scopePending($query)
    {
        return $query->where('status', TaskStatus::Pending->value);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', TaskStatus::Completed->value);
    }

    public function scopeNotCompleted($query)
    {
        return $query->where('status', '!=', TaskStatus::Completed->value);
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', TaskStatus::InProgress->value);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(TaskCategory::class);
    }

    public function goal(): BelongsTo
    {
        return $this->belongsTo(Goal::class);
    }

    public function milestone(): BelongsTo
    {
        return $this->belongsTo(GoalMilestone::class);
    }
}
