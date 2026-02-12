<?php

namespace App\Listeners;

use App\Events\HabitCompleted;
use App\Events\RoutineCompleted;
use App\Events\TaskCompleted;
use App\Events\WaterLogged;
use App\Services\AchievementService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class CheckAchievements implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct(protected AchievementService $achievementService) {}

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        if ($event instanceof HabitCompleted) {
            $this->achievementService->checkAchievements($event->user, 'habit_completed', $event->habit);
        } elseif ($event instanceof TaskCompleted) {
            $this->achievementService->checkAchievements($event->user, 'tasks_completed', $event->task);
        } elseif ($event instanceof RoutineCompleted) {
            $this->achievementService->checkAchievements($event->user, 'early_routine_completion', $event->completion);
        } elseif ($event instanceof WaterLogged) {
            $this->achievementService->checkAchievements($event->user, 'water_logged', $event->amount);
            $this->achievementService->checkAchievements($event->user, 'water_streak', $event->amount);
        }

        // General checks
        $this->achievementService->checkAchievements($event->user, 'xp_milestone');
    }
}
