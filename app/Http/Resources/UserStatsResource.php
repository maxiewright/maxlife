<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserStatsResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'level' => $this->level,
            'current_xp' => $this->current_xp,
            'total_xp' => $this->total_xp,
            'current_streak' => $this->current_streak,
            'longest_streak' => $this->longest_streak,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

