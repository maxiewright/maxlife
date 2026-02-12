<?php

namespace App\Http\Controllers;

use App\Models\Routine;
use App\Services\GamificationService;
use Illuminate\Http\Request;

class RoutineCompletionController extends Controller
{
    public function __construct(protected GamificationService $gamification) {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Routine $routine): \Illuminate\Http\RedirectResponse
    {
        try {
            $this->authorize('update', $routine);

            $today = now()->format('Y-m-d');

            // Check if already completed for today
            $existingCompletion = $routine->completions()
                ->where('user_id', $request->user()->id)
                ->whereDate('completed_date', $today)
                ->first();

            if ($existingCompletion) {
                // Toggle off
                $existingCompletion->delete();

                return redirect()->back()->with('success', 'Routine uncompleted.');
            }

            // Create completion
            $completion = $routine->completions()->create([
                'user_id' => $request->user()->id,
                'completed_at' => now(),
                'completed_date' => $today,
            ]);

            // Award XP
            if ($routine->xp_value > 0) {
                $this->gamification->awardXp($request->user(), $routine->xp_value, "Completed routine: {$routine->name}");
            }

            // Dispatch Event
            \App\Events\RoutineCompleted::dispatch($request->user(), $routine, $completion);

            return redirect()->back()->with('success', 'Routine completed!');
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return back()->withErrors(['message' => 'You are not authorized to complete this routine.']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error completing routine', [
                'user_id' => auth()->id(),
                'routine_id' => $routine->id,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to complete routine. Please try again.']);
        }
    }
}
