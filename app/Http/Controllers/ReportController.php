<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ReportController extends Controller
{
    public function index(Request $request): \Inertia\Response
    {
        try {
            $user = $request->user();

            // 1. Weekly XP Growth (Fake data based on logs for now, or just use daily stats if we had history)
            // Since we don't have historical XP table (only current in UserStats), we'll estimate or just show current.
            // Let's rely on HabitLogs count * 10 XP as a proxy for "Activity".

            $dailyActivity = DB::table('habit_logs')
                ->where('habit_logs.created_at', '>=', now()->subDays(7))
                // Join habits to check user_id if needed, but habit_logs has foreign key via habit
                ->join('habits', 'habit_logs.habit_id', '=', 'habits.id')
                ->where('habits.user_id', $user->id)
                ->select(DB::raw('DATE(habit_logs.logged_date) as date'), DB::raw('count(*) as count'))
                ->groupBy('date')
                ->orderBy('date')
                ->get();

            // Fill missing dates
            $chartData = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i)->format('Y-m-d');
                $found = $dailyActivity->firstWhere('date', $date);
                $chartData[] = [
                    'date' => now()->subDays($i)->format('D'), // Mon, Tue
                    'value' => $found ? $found->count * 10 : 0, // 10 XP per habit
                ];
            }

            // 2. Habit Adherence
            $totalHabits = $user->habits()->where('is_active', true)->count();
            $completedToday = $user->habits()->whereHas('logs', fn ($q) => $q->where('logged_date', now()->format('Y-m-d')))->count();
            $adherence = $totalHabits > 0 ? round(($completedToday / $totalHabits) * 100) : 0;

            return Inertia::render('Reports/Index', [
                'xpChart' => $chartData,
                'adherence' => $adherence,
                'stats' => [
                    'total_habits_logged' => $user->habits()->count(), // simplistic
                    'current_streak' => $user->stats->current_streak ?? 0,
                ],
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error loading reports', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to load reports. Please try again.']);
        }
    }
}
