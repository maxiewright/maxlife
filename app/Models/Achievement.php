<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'xp_reward',
        'coins_reward',
        'requirement_type',
        'requirement_value',
        'is_secret',
        'sort_order',
    ];

    protected $casts = [
        'xp_reward' => 'integer',
        'coins_reward' => 'integer',
        'requirement_value' => 'integer',
        'is_secret' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_achievements')
            ->withPivot('unlocked_at');
    }
}
