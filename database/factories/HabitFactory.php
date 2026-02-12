<?php

namespace Database\Factories;

use App\Models\Habit;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Habit>
 */
class HabitFactory extends Factory
{
    protected $model = Habit::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => $this->faker->sentence(3),
            'icon' => 'heroicon-o-check',
            'color' => $this->faker->hexColor(),
            'frequency_type' => 'daily',
            'frequency_target' => 1,
            'frequency_days' => [],
            'reminder_time' => '09:00',
            'current_streak' => 0,
            'longest_streak' => 0,
            'xp_value' => 10,
            'is_positive' => true,
            'sort_order' => 1,
            'is_active' => true,
        ];
    }
}
