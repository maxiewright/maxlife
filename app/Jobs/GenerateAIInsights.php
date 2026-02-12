<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\AI\AICoachService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class GenerateAIInsights implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     */
    public int $tries = 3;

    /**
     * The number of seconds to wait before retrying the job.
     */
    public int $backoff = 60;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public int $userId
    ) {}

    /**
     * Execute the job.
     */
    public function handle(AICoachService $aiCoachService): void
    {
        try {
            $user = User::findOrFail($this->userId);
            $insights = $aiCoachService->generateInsights($user);

            // Cache the insights for the day
            $today = now()->format('Y-m-d');
            $cacheKey = "ai_insights_{$user->id}_{$today}";
            Cache::put($cacheKey, $insights, 60 * 60 * 24);
        } catch (\Exception $e) {
            Log::error('AI Insights generation failed', [
                'user_id' => $this->userId,
                'error' => $e->getMessage(),
            ]);

            throw $e; // Re-throw to trigger retry mechanism
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('AI Insights job failed after all retries', [
            'user_id' => $this->userId,
            'error' => $exception->getMessage(),
        ]);
    }
}
