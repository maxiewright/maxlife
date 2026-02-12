<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AchievementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): \Inertia\Response
    {
        try {
            $user = $request->user();
            $user->load('achievements'); // Load unlocked achievements

            $allAchievements = Achievement::orderBy('sort_order', 'asc')->get();

            // Transform for frontend
            $achievements = $allAchievements->map(function ($achievement) use ($user) {
                $unlocked = $user->achievements->contains($achievement->id);
                $unlockedAt = $unlocked ? $user->achievements->find($achievement->id)->pivot->unlocked_at : null;

                return array_merge($achievement->toArray(), [
                    'unlocked' => $unlocked,
                    'unlocked_at' => $unlockedAt,
                    // 'progress' => $this->calculateProgress($user, $achievement), // Optional
                ]);
            });

            return Inertia::render('Achievements/Index', [
                'achievements' => $achievements,
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error loading achievements', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to load achievements. Please try again.']);
        }
    }
}
