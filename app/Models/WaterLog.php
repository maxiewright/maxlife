<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WaterLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'amount_ml',
        'logged_at',
        'logged_date',
    ];

    protected $casts = [
        'amount_ml' => 'integer',
        'logged_at' => 'datetime',
        'logged_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
