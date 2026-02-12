<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Workout extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'workout_type_id',
        'name',
        'duration_minutes',
        'intensity',
        'notes',
        'calories_burned',
        'logged_at',
        'xp_earned',
    ];

    protected $casts = [
        'duration_minutes' => 'integer',
        'calories_burned' => 'integer',
        'logged_at' => 'datetime',
        'xp_earned' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function type()
    {
        return $this->belongsTo(WorkoutType::class, 'workout_type_id');
    }
}
