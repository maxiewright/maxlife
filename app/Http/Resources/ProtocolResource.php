<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProtocolResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'goal_id' => $this->goal_id,
            'title' => $this->title,
            'icon' => $this->icon,
            'description' => $this->description,
            'highlight_text' => $this->highlight_text,
            'color_theme' => $this->color_theme,
            'sort_order' => $this->sort_order,
        ];
    }
}
