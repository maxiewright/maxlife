<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreHabitLogRequest;
use App\Models\Habit;
use App\Services\GamificationService;
use Illuminate\Http\Request;

class HabitLogController extends Controller
{
    public function __construct(protected GamificationService $gamification) {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreHabitLogRequest $request, Habit $habit): \Illuminate\Http\RedirectResponse
    {
        try {
            $this->authorize('update', $habit);

            $today = now()->format('Y-m-d');

            // Check if already logged for today
            $existingLog = $habit->logs()
                ->where('user_id', $request->user()->id)
                ->whereDate('logged_date', $today)
                ->first();

            if ($existingLog) {
                // If already logged, toggle it off (delete)
                // Note: We are currently NOT reverting XP to avoid negative reinforcement or complex rollback logic
                // But we could if strictly needed. For now, let's just delete the log.
                $existingLog->delete();

                // Decrement streak if removing today's log?
                // This logic can get complex. For MVP, we'll just remove the log.
                // A more robust system would recalculate streaks.

                return redirect()->back()->with('success', 'Habit uncompleted.');
            }

            // Create log
            $habit->logs()->create([
                'user_id' => $request->user()->id,
                'logged_at' => now(),
                'logged_date' => $today,
                'notes' => $request->input('notes'),
            ]);

            // Award XP
            if ($habit->xp_value > 0) {
                $this->gamification->awardXp($request->user(), $habit->xp_value, "Completed habit: {$habit->name}");
            }

            // Update streak (simplified logic for MVP)
            $habit->increment('current_streak');
            if ($habit->current_streak > $habit->longest_streak) {
                $habit->update(['longest_streak' => $habit->current_streak]);
            }

            // Dispatch Event
            \App\Events\HabitCompleted::dispatch($request->user(), $habit);

            return redirect()->back()->with('success', 'Habit completed!');
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return back()->withErrors(['message' => 'You are not authorized to log this habit.']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error logging habit', [
                'user_id' => auth()->id(),
                'habit_id' => $habit->id,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to log habit. Please try again.']);
        }
    }
}
