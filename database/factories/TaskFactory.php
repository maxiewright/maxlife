<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'priority' => 'medium',
            'status' => 'pending',
            'due_date' => $this->faker->date(),
            'estimated_minutes' => 30,
            'xp_value' => 20,
            'sort_order' => 1,
        ];
    }
}
