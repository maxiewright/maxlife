<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\RoutineCompletion>
 */
class RoutineCompletionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = \App\Models\RoutineCompletion::class;

    public function definition(): array
    {
        return [
            'routine_id' => \App\Models\Routine::factory(),
            'user_id' => \App\Models\User::factory(),
            'completed_at' => now(),
            'completed_date' => now()->format('Y-m-d'),
        ];
    }
}
