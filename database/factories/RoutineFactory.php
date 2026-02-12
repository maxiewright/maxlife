<?php

namespace Database\Factories;

use App\Models\Routine;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class RoutineFactory extends Factory
{
    protected $model = Routine::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => $this->faker->sentence(3),
            'icon' => 'heroicon-o-list-bullet',
            'time_of_day' => 'morning',
            'days_of_week' => ['mon', 'tue', 'wed', 'thu', 'fri'],
            'reminder_time' => '07:00',
            'xp_value' => 50,
            'sort_order' => 1,
            'is_active' => true,
        ];
    }
}
