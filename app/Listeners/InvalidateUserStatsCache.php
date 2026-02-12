<?php

namespace App\Listeners;

use App\Events\HabitCompleted;
use App\Events\RoutineCompleted;
use App\Events\TaskCompleted;
use App\Events\WaterLogged;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Cache;

class InvalidateUserStatsCache implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        $user = match (true) {
            $event instanceof HabitCompleted => $event->user,
            $event instanceof RoutineCompleted => $event->user,
            $event instanceof TaskCompleted => $event->user,
            $event instanceof WaterLogged => $event->user,
            default => null,
        };

        if (! $user) {
            return;
        }

        $today = now()->format('Y-m-d');
        $cacheKey = "user_stats_{$user->id}_{$today}";

        // Clear the cached stats for today
        Cache::forget($cacheKey);

        // Also clear AI insights cache if it exists (since stats affect insights)
        $insightsCacheKey = "ai_insights_{$user->id}_{$today}";
        Cache::forget($insightsCacheKey);
    }
}
