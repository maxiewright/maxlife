<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GoalResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'icon' => $this->icon,
            'color' => $this->color,
            'status' => $this->status?->value ?? $this->status,
            'priority' => $this->priority,
            'start_date' => $this->start_date?->format('Y-m-d'),
            'target_date' => $this->target_date?->format('Y-m-d'),
            'completed_at' => $this->completed_at,
            'progress_percentage' => $this->progress_percentage,
            'progress_type' => $this->progress_type,
            'xp_reward' => $this->xp_reward,
            'is_featured' => $this->is_featured,
            'sort_order' => $this->sort_order,
            'milestones' => MilestoneResource::collection($this->whenLoaded('milestones')),
            'protocols' => ProtocolResource::collection($this->whenLoaded('protocols')),
            'milestones_count' => $this->whenCounted('milestones'),
            'completed_milestones_count' => $this->whenLoaded('milestones', function () {
                return $this->milestones->where('status', \App\Enums\MilestoneStatus::Completed)->count();
            }),
        ];
    }
}
