<?php

namespace App\Models;

use App\Enums\MilestoneStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GoalMilestone extends Model
{
    use HasFactory;

    protected $fillable = [
        'goal_id',
        'title',
        'description',
        'date_start',
        'date_end',
        'status',
        'difficulty',
        'difficulty_label',
        'xp_reward',
        'sort_order',
        'completed_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'date_start' => 'date',
            'date_end' => 'date',
            'completed_at' => 'datetime',
            'xp_reward' => 'integer',
            'sort_order' => 'integer',
            'status' => MilestoneStatus::class,
        ];
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', MilestoneStatus::Completed->value);
    }

    public function scopePending($query)
    {
        return $query->where('status', MilestoneStatus::Pending->value);
    }

    public function goal(): BelongsTo
    {
        return $this->belongsTo(Goal::class);
    }
}
