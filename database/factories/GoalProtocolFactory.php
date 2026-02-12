<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GoalProtocol>
 */
class GoalProtocolFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = \App\Models\GoalProtocol::class;

    public function definition(): array
    {
        return [
            'goal_id' => \App\Models\Goal::factory(),
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'icon' => 'heroicon-o-check',
            'sort_order' => 0,
        ];
    }
}
