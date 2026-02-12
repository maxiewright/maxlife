<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoutineResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'icon' => $this->icon,
            'time_of_day' => $this->time_of_day,
            'days_of_week' => $this->days_of_week,
            'reminder_time' => $this->reminder_time?->format('H:i'),
            'xp_value' => $this->xp_value,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
            'completions' => RoutineCompletionResource::collection($this->whenLoaded('completions')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

