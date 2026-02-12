<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoutineCompletion extends Model
{
    use HasFactory;

    protected $fillable = [
        'routine_id',
        'user_id',
        'completed_at',
        'completed_date',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
        'completed_date' => 'date',
    ];

    public function routine()
    {
        return $this->belongsTo(Routine::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
