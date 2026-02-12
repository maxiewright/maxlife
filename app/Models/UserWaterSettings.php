<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserWaterSettings extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'daily_goal_ml',
        'glass_size_ml',
        'reminder_enabled',
        'reminder_interval_minutes',
        'reminder_start_time',
        'reminder_end_time',
    ];

    protected $attributes = [
        'daily_goal_ml' => 2000,
        'glass_size_ml' => 250,
        'reminder_enabled' => true,
        'reminder_interval_minutes' => 60,
        'reminder_start_time' => '08:00',
        'reminder_end_time' => '20:00',
    ];

    protected $casts = [
        'daily_goal_ml' => 'integer',
        'glass_size_ml' => 'integer',
        'reminder_enabled' => 'boolean',
        'reminder_interval_minutes' => 'integer',
        'reminder_start_time' => 'datetime:H:i',
        'reminder_end_time' => 'datetime:H:i',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
