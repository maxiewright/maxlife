<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'priority' => $this->priority,
            'status' => $this->status?->value ?? $this->status,
            'due_date' => $this->due_date?->format('Y-m-d'),
            'due_time' => $this->due_time?->format('H:i'),
            'estimated_minutes' => $this->estimated_minutes,
            'actual_minutes' => $this->actual_minutes,
            'xp_value' => $this->xp_value,
            'completed_at' => $this->completed_at,
            'category_id' => $this->category_id,
            'goal_id' => $this->goal_id,
            'milestone_id' => $this->milestone_id,
            'sort_order' => $this->sort_order,
            'category' => new TaskCategoryResource($this->whenLoaded('category')),
            'goal' => new GoalResource($this->whenLoaded('goal')),
            'milestone' => new MilestoneResource($this->whenLoaded('milestone')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

