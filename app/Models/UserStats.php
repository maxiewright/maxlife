<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserStats extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'level',
        'total_xp',
        'current_xp',
        'coins',
        'current_streak',
        'longest_streak',
        'perfect_days_count',
        'goals_completed_count',
    ];

    protected $attributes = [
        'level' => 1,
        'total_xp' => 0,
        'current_xp' => 0,
        'coins' => 0,
        'current_streak' => 0,
        'longest_streak' => 0,
        'perfect_days_count' => 0,
        'goals_completed_count' => 0,
    ];

    protected $casts = [
        'level' => 'integer',
        'total_xp' => 'integer',
        'current_xp' => 'integer',
        'coins' => 'integer',
        'current_streak' => 'integer',
        'longest_streak' => 'integer',
        'perfect_days_count' => 'integer',
        'goals_completed_count' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
