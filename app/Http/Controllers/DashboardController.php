<?php

namespace App\Http\Controllers;

use App\Services\GamificationService;
use App\Services\MotivationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function __construct(
        protected GamificationService $gamificationService,
        protected MotivationService $motivationService
    ) {}

    /**
     * Display the dashboard with optimized queries and caching.
     */
    public function index(Request $request): \Inertia\Response
    {
        $user = $request->user();
        $today = now()->format('Y-m-d');

        // Ensure stats exist
        if (! $user->stats) {
            $user->stats()->create();
            $user->refresh();
        }

        // Cache user stats calculations for 5 minutes
        $statsCacheKey = "user_stats_{$user->id}_{$today}";
        $stats = Cache::remember($statsCacheKey, 300, function () use ($user, $today) {
            return [
                'water' => $this->getWaterStats($user, $today),
                'habits' => $this->getHabitsStats($user, $today),
                'tasks' => $this->getTasksStats($user, $today),
                'routines' => $this->getRoutinesStats($user, $today),
            ];
        });

        // Get daily quote (already cached in MotivationService)
        $dailyQuote = $this->motivationService->getDailyQuote();

        // Get AI messages with eager loading
        $aiMessages = $user->aiChatMessages()
            ->latest()
            ->take(50)
            ->get()
            ->reverse()
            ->values();

        $response = Inertia::render('Dashboard', [
            'stats' => $user->stats,
            'gamification' => [
                'level' => $user->stats->level ?? 1,
                'current_xp' => $user->stats->current_xp ?? 0,
                'total_xp' => $user->stats->total_xp ?? 0,
                'next_level_xp' => $this->gamificationService->xpForNextLevel($user->stats->level ?? 1),
            ],
            'water' => $stats['water'],
            'habits' => $stats['habits'],
            'tasks' => $stats['tasks'],
            'routines' => $stats['routines'],
            'dailyQuote' => $dailyQuote,
            'aiMessages' => $aiMessages,
        ]);

        // Add cache headers (data is already cached, this is for HTTP caching)
        $response->toResponse($request)->header('Cache-Control', 'private, max-age=300');

        return $response;
    }

    /**
     * Get water statistics for the user.
     *
     * @param  \App\Models\User  $user
     * @param  string  $today
     * @return array{total_ml: int, target_ml: int}
     */
    protected function getWaterStats(\App\Models\User $user, string $today): array
    {
        $totalMl = (int) $user->waterLogs()
            ->where('logged_date', $today)
            ->sum('amount_ml');

        // Get target from user settings or use default from config
        $targetMl = $user->waterSettings?->daily_goal_ml ?? config('maxlife.water.default_daily_goal_ml');

        return [
            'total_ml' => $totalMl,
            'target_ml' => $targetMl,
        ];
    }

    /**
     * Get habits statistics with optimized query.
     *
     * @param  \App\Models\User  $user
     * @param  string  $today
     * @return array{completed: int, total: int}
     */
    protected function getHabitsStats(\App\Models\User $user, string $today): array
    {
        // Use a single query with subquery to count completed habits
        $completed = $user->habits()
            ->where('is_active', true)
            ->whereHas('logs', fn ($q) => $q->where('logged_date', $today))
            ->count();

        $total = $user->habits()
            ->where('is_active', true)
            ->count();

        return [
            'completed' => $completed,
            'total' => $total,
        ];
    }

    /**
     * Get tasks statistics with optimized query.
     *
     * @param  \App\Models\User  $user
     * @param  string  $today
     * @return array{pending: int, completed_today: int}
     */
    protected function getTasksStats(\App\Models\User $user, string $today): array
    {
        $pending = $user->tasks()
            ->where('status', 'pending')
            ->count();

        $completedToday = $user->tasks()
            ->where('status', 'completed')
            ->whereDate('completed_at', $today)
            ->count();

        return [
            'pending' => $pending,
            'completed_today' => $completedToday,
        ];
    }

    /**
     * Get routines statistics with optimized query.
     *
     * @param  \App\Models\User  $user
     * @param  string  $today
     * @return array{completed: int, total: int}
     */
    protected function getRoutinesStats(\App\Models\User $user, string $today): array
    {
        $completed = $user->routines()
            ->where('is_active', true)
            ->whereHas('completions', fn ($q) => $q->where('completed_date', $today))
            ->count();

        $total = $user->routines()
            ->where('is_active', true)
            ->count();

        return [
            'completed' => $completed,
            'total' => $total,
        ];
    }
}
