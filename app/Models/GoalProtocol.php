<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GoalProtocol extends Model
{
    use HasFactory;

    protected $fillable = [
        'goal_id',
        'title',
        'icon',
        'description',
        'highlight_text',
        'color_theme',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function goal()
    {
        return $this->belongsTo(Goal::class);
    }
}
