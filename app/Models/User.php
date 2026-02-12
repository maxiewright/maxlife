<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    public function stats()
    {
        return $this->hasOne(UserStats::class);
    }

    public function waterSettings()
    {
        return $this->hasOne(UserWaterSettings::class);
    }

    public function motivationSettings()
    {
        return $this->hasOne(UserMotivationSettings::class);
    }

    public function achievements()
    {
        return $this->belongsToMany(Achievement::class, 'user_achievements')
            ->withPivot('unlocked_at');
    }

    public function goals()
    {
        return $this->hasMany(Goal::class);
    }

    public function routines()
    {
        return $this->hasMany(Routine::class);
    }

    public function habits()
    {
        return $this->hasMany(Habit::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function workouts()
    {
        return $this->hasMany(Workout::class);
    }

    public function favoriteQuotes()
    {
        return $this->belongsToMany(MotivationQuote::class, 'user_favorite_quotes');
    }

    public function waterLogs()
    {
        return $this->hasMany(WaterLog::class);
    }

    public function friendships()
    {
        return $this->hasMany(\App\Models\Friendship::class, 'user_id');
    }

    public function pendingFriendRequests()
    {
        return $this->hasMany(\App\Models\Friendship::class, 'friend_id')->where('status', 'pending');
    }

    public function aiChatMessages()
    {
        return $this->hasMany(AIChatMessage::class);
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar_path',
        'bio',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }
}
