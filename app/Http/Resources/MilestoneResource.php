<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MilestoneResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'goal_id' => $this->goal_id,
            'title' => $this->title,
            'description' => $this->description,
            'date_start' => $this->date_start?->format('Y-m-d'),
            'date_end' => $this->date_end?->format('Y-m-d'),
            'status' => $this->status?->value ?? $this->status,
            'difficulty' => $this->difficulty,
            'difficulty_label' => $this->difficulty_label,
            'xp_reward' => $this->xp_reward,
            'sort_order' => $this->sort_order,
            'completed_at' => $this->completed_at,
            'notes' => $this->notes,
        ];
    }
}
