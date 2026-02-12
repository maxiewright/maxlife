<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AchievementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'icon' => $this->icon,
            'requirement_type' => $this->requirement_type,
            'requirement_value' => $this->requirement_value,
            'xp_reward' => $this->xp_reward,
            'unlocked_at' => $this->whenPivotLoaded('user_achievements', function () {
                return $this->pivot->unlocked_at;
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

