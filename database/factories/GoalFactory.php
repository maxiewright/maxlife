<?php

namespace Database\Factories;

use App\Models\Goal;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class GoalFactory extends Factory
{
    protected $model = Goal::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'icon' => '🎯',
            'color' => $this->faker->hexColor(),
            'status' => 'not_started',
            'priority' => $this->faker->randomElement(['low', 'medium', 'high', 'urgent']),
            'progress_percentage' => 0,
            'start_date' => now(),
            'target_date' => now()->addMonth(),
        ];
    }
}
