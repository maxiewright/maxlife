<?php

namespace Database\Seeders;

use App\Models\Achievement;
use Illuminate\Database\Seeder;

class AchievementSeeder extends Seeder
{
    public function run(): void
    {
        $achievements = [
            [
                'name' => 'First Blood',
                'slug' => 'first-blood',
                'description' => 'Complete your first task',
                'icon' => '⚔️',
                'xp_reward' => 50,
                'requirement_type' => 'tasks_completed',
                'requirement_value' => 1,
            ],
            [
                'name' => 'Early Bird',
                'slug' => 'early-bird',
                'description' => 'Complete a morning routine before 7 AM',
                'icon' => 'tj️',
                'xp_reward' => 100,
                'requirement_type' => 'early_routine_completion',
                'requirement_value' => 1,
            ],
            [
                'name' => 'Night Owl',
                'slug' => 'night-owl',
                'description' => 'Log activity after 10 PM',
                'icon' => '🦉',
                'xp_reward' => 100,
                'requirement_type' => 'late_activity',
                'requirement_value' => 1,
            ],
            [
                'name' => 'Hydration Hero',
                'slug' => 'hydration-hero',
                'description' => 'Hit water goal 7 days straight',
                'icon' => '💧',
                'xp_reward' => 200,
                'requirement_type' => 'water_streak',
                'requirement_value' => 7,
            ],
            [
                'name' => 'Iron Will',
                'slug' => 'iron-will',
                'description' => 'Achieve a 30-day streak',
                'icon' => '🛡️',
                'xp_reward' => 1000,
                'requirement_type' => 'daily_streak',
                'requirement_value' => 30,
            ],
            [
                'name' => 'Gym Rat',
                'slug' => 'gym-rat',
                'description' => 'Log 50 workouts',
                'icon' => '🏋️',
                'xp_reward' => 500,
                'requirement_type' => 'workouts_logged',
                'requirement_value' => 50,
            ],
            [
                'name' => 'Goal Getter',
                'slug' => 'goal-getter',
                'description' => 'Complete your first goal',
                'icon' => '🎯',
                'xp_reward' => 250,
                'requirement_type' => 'goals_completed',
                'requirement_value' => 1,
            ],
            [
                'name' => 'Visionary',
                'slug' => 'visionary',
                'description' => 'Create 10 goals',
                'icon' => '🔮',
                'xp_reward' => 300,
                'requirement_type' => 'goals_created',
                'requirement_value' => 10,
            ],
            [
                'name' => 'Milestone Master',
                'slug' => 'milestone-master',
                'description' => 'Complete 50 milestones',
                'icon' => '🚩',
                'xp_reward' => 750,
                'requirement_type' => 'milestones_completed',
                'requirement_value' => 50,
            ],
            [
                'name' => 'Century',
                'slug' => 'century',
                'description' => 'Reach Level 100',
                'icon' => '💯',
                'xp_reward' => 5000,
                'coins_reward' => 100,
                'requirement_type' => 'level_reached',
                'requirement_value' => 100,
                'is_secret' => true,
            ],
        ];

        foreach ($achievements as $achievement) {
            Achievement::updateOrCreate(
                ['slug' => $achievement['slug']],
                $achievement
            );
        }
    }
}
