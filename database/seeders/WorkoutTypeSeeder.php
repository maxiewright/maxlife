<?php

namespace Database\Seeders;

use App\Models\WorkoutType;
use Illuminate\Database\Seeder;

class WorkoutTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'Strength Training', 'icon' => '🏋️', 'default_xp' => 50],
            ['name' => 'Running', 'icon' => '🏃', 'default_xp' => 60],
            ['name' => 'Cycling', 'icon' => '🚴', 'default_xp' => 50],
            ['name' => 'Yoga', 'icon' => '🧘', 'default_xp' => 30],
            ['name' => 'Swimming', 'icon' => '🏊', 'default_xp' => 60],
            ['name' => 'Combat Sports/Martial Arts', 'icon' => '🥊', 'default_xp' => 70],
            ['name' => 'Walking', 'icon' => '🚶', 'default_xp' => 25],
            ['name' => 'Home Workout', 'icon' => '🏠', 'default_xp' => 40],
            ['name' => 'Team Sports', 'icon' => '⚽', 'default_xp' => 60],
            ['name' => 'Custom', 'icon' => '🎯', 'default_xp' => 30],
        ];

        foreach ($types as $index => $type) {
            WorkoutType::updateOrCreate(
                ['name' => $type['name']],
                array_merge($type, ['is_default' => true, 'sort_order' => $index, 'user_id' => null])
            );
        }
    }
}
