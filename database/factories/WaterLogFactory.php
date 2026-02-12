<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\WaterLog;
use Illuminate\Database\Eloquent\Factories\Factory;

class WaterLogFactory extends Factory
{
    protected $model = WaterLog::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'amount_ml' => 250,
            'logged_at' => now(),
            'logged_date' => now()->format('Y-m-d'),
        ];
    }
}
