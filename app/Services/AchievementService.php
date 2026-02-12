<?php

namespace App\Services;

use App\Events\AchievementUnlocked;
use App\Models\Achievement;
use App\Models\User;

class AchievementService
{
    /**
     * Check constraints and unlock achievements for a user based on a trigger.
     */
    public function checkAchievements(User $user, string $triggerType, mixed $data = null): void
    {
        // Get all achievements for this trigger that the user hasn't already unlocked
        $potentialAchievements = Achievement::where('requirement_type', $triggerType)
            ->whereDoesntHave('users', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->get();

        foreach ($potentialAchievements as $achievement) {
            if ($this->checkRequirement($user, $achievement, $data)) {
                $this->unlock($user, $achievement);
            }
        }
    }

    /**
     * Check if user meets the specific requirement of an achievement.
     */
    protected function checkRequirement(User $user, Achievement $achievement, mixed $data): bool
    {
        $value = $achievement->requirement_value;

        return match ($achievement->requirement_type) {
            'habit_completed' => \App\Models\HabitLog::whereHas('habit', fn ($q) => $q->where('user_id', $user->id))->count() >= $value,
            'tasks_completed' => $user->tasks()->completed()->count() >= $value,
            'early_routine_completion' => $this->checkEarlyRoutine($user, $data, $value),
            'water_streak' => $this->checkWaterStreak($user, $value),
            default => false,
        };
    }

    protected function checkEarlyRoutine(User $user, mixed $data, int $hourLimit): bool
    {
        if (! $data instanceof \App\Models\RoutineCompletion) {
            return false;
        }

        // Check if routine was completed before the specified hour (e.g., before 8 AM)
        $completedHour = (int) $data->completed_at->format('H');

        return $completedHour < $hourLimit;
    }

    protected function checkWaterStreak(User $user, int $days): bool
    {
        // Get user's water goal from settings or use default
        $dailyGoal = $user->waterSettings?->daily_goal_ml ?? config('maxlife.water.default_daily_goal_ml');

        // Calculate consecutive days where user met their water goal
        $currentDate = now()->startOfDay();
        $streak = 0;

        // Check backwards from today
        for ($i = 0; $i < $days; $i++) {
            $checkDate = $currentDate->copy()->subDays($i);
            $totalMl = $user->waterLogs()
                ->where('logged_date', $checkDate->format('Y-m-d'))
                ->sum('amount_ml');

            if ($totalMl >= $dailyGoal) {
                $streak++;
            } else {
                // Streak broken, no need to check further
                break;
            }
        }

        return $streak >= $days;
    }

    /**
     * Unlock an achievement for a user.
     */
    public function unlock(User $user, Achievement $achievement): void
    {
        \Illuminate\Support\Facades\DB::transaction(function () use ($user, $achievement) {
            // Check if already unlocked to prevent duplicates
            if ($user->achievements()->where('achievement_id', $achievement->id)->exists()) {
                return;
            }

            $user->achievements()->attach($achievement->id, ['unlocked_at' => now()]);

            AchievementUnlocked::dispatch($user, $achievement);

            // Award XP if reward is set
            if ($achievement->xp_reward > 0) {
                $gamificationService = app(\App\Services\GamificationService::class);
                $gamificationService->awardXp($user, $achievement->xp_reward, "Unlocked achievement: {$achievement->title}");
            }
        });
    }
}
