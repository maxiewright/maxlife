<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HabitResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'icon' => $this->icon,
            'color' => $this->color,
            'frequency_type' => $this->frequency_type,
            'frequency_target' => $this->frequency_target,
            'frequency_days' => $this->frequency_days,
            'reminder_time' => $this->reminder_time?->format('H:i'),
            'current_streak' => $this->current_streak,
            'longest_streak' => $this->longest_streak,
            'xp_value' => $this->xp_value,
            'is_positive' => $this->is_positive,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
            'logs' => HabitLogResource::collection($this->whenLoaded('logs')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

