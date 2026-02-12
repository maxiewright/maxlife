<?php

namespace Database\Factories;

use App\Models\Goal;
use App\Models\GoalMilestone;
use Illuminate\Database\Eloquent\Factories\Factory;

class GoalMilestoneFactory extends Factory
{
    protected $model = GoalMilestone::class;

    public function definition(): array
    {
        return [
            'goal_id' => Goal::factory(),
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->sentence(),
            'status' => 'pending',
            'date_start' => now(),
            'date_end' => now()->addWeek(),
            'xp_reward' => 20,
            'sort_order' => 0,
        ];
    }
}
