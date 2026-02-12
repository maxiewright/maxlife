<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HabitLogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'habit_id' => $this->habit_id,
            'user_id' => $this->user_id,
            'logged_at' => $this->logged_at,
            'logged_date' => $this->logged_date?->format('Y-m-d'),
            'notes' => $this->notes,
            'habit' => new HabitResource($this->whenLoaded('habit')),
            'user' => new UserResource($this->whenLoaded('user')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

