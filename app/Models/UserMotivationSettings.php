<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserMotivationSettings extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'daily_quote_enabled',
        'daily_quote_time',
        'random_motivation_enabled',
        'random_motivation_frequency',
        'preferred_categories',
    ];

    protected $attributes = [
        'daily_quote_enabled' => true,
        'daily_quote_time' => '07:00',
        'random_motivation_enabled' => true,
        'random_motivation_frequency' => 2,
    ];

    protected $casts = [
        'daily_quote_enabled' => 'boolean',
        'daily_quote_time' => 'datetime:H:i',
        'random_motivation_enabled' => 'boolean',
        'random_motivation_frequency' => 'integer',
        'preferred_categories' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
