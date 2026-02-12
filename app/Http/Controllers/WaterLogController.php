<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWaterLogRequest;
use App\Services\GamificationService;
use Illuminate\Http\Request;

class WaterLogController extends Controller
{
    public function __construct(protected GamificationService $gamification) {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreWaterLogRequest $request): \Illuminate\Http\RedirectResponse
    {
        try {
            $validated = $request->validated();

            $log = $request->user()->waterLogs()->create([
                'amount_ml' => $validated['amount_ml'],
                'logged_at' => now(),
                'logged_date' => now()->format('Y-m-d'),
            ]);

            // Award XP: 5 XP per 250ml (approx)
            // Let's say if they log 250 -> 5 XP. 500 -> 10 XP.
            // Formula: floor(amount / 250) * 5
            // Minimum 5 XP for any log? Or strict?
            // Let's be generous: 5 XP minimal for any water log, plus bonus for large amounts?
            // Plan said: "Award 5 XP per 250ml log."
            // I'll stick to: round(amount / 250) * 5. If < 250, maybe 0?
            // Let's implement: 1 XP per 50ml? = 5 XP per 250ml.
            // XP = floor($amount / 50).
            // Example: 250ml / 50 = 5 XP.
            // 100ml / 50 = 2 XP.

            $xp = floor($validated['amount_ml'] / 50);

            if ($xp > 0) {
                $this->gamification->awardXp($request->user(), (int) $xp, "Drank {$validated['amount_ml']}ml water");
            }

            \App\Events\WaterLogged::dispatch($request->user(), (int) $validated['amount_ml']);

            return redirect()->back()->with('success', 'Water logged!');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error logging water', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to log water. Please try again.']);
        }
    }
}
