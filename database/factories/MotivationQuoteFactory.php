<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MotivationQuote>
 */
class MotivationQuoteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'quote' => fake()->sentence(10),
            'author' => fake()->name(),
            'category' => fake()->randomElement(['general', 'fitness', 'productivity', 'discipline', 'success', 'goals']),
            'is_active' => true,
        ];
    }
}
