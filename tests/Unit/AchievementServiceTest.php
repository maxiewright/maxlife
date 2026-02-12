<?php

namespace Tests\Unit;

use App\Models\Achievement;
use App\Models\User;
use App\Services\AchievementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AchievementServiceTest extends TestCase
{
    use RefreshDatabase;

    protected AchievementService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new AchievementService;
        // Seed achievements
        Achievement::factory()->create([
            'requirement_type' => 'habit_completed',
            'requirement_value' => 1,
            'name' => 'First Step',
        ]);
        Achievement::factory()->create([
            'requirement_type' => 'habit_completed',
            'requirement_value' => 5,
            'name' => 'High Five',
        ]);
    }

    public function test_unlocks_achievement_when_threshold_met()
    {
        \Illuminate\Support\Facades\Event::fake();

        $user = User::factory()->create();
        $habit = \App\Models\Habit::factory()->create(['user_id' => $user->id]);
        \App\Models\HabitLog::factory()->create(['habit_id' => $habit->id]);

        $this->service->checkAchievements($user, 'habit_completed', 1);

        $this->assertDatabaseHas('user_achievements', [
            'user_id' => $user->id,
            'achievement_id' => Achievement::where('name', 'First Step')->first()->id,
        ]);

        \Illuminate\Support\Facades\Event::assertDispatched(\App\Events\AchievementUnlocked::class);
    }

    public function test_does_not_unlock_again_if_already_unlocked()
    {
        \Illuminate\Support\Facades\Event::fake();

        $user = User::factory()->create();
        $achievement = Achievement::where('name', 'First Step')->first();
        $user->achievements()->attach($achievement, ['unlocked_at' => now()]);

        $this->service->checkAchievements($user, 'habit_completed', 1);

        \Illuminate\Support\Facades\Event::assertNotDispatched(\App\Events\AchievementUnlocked::class);
    }
}
