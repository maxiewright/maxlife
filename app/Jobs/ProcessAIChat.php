<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\AI\AICoachService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessAIChat implements ShouldQueue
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
        public int $userId,
        public string $message
    ) {}

    /**
     * Execute the job.
     */
    public function handle(AICoachService $aiCoachService): void
    {
        try {
            $user = User::findOrFail($this->userId);
            $aiCoachService->chat($user, $this->message);
        } catch (\Exception $e) {
            Log::error('AI Chat processing failed', [
                'user_id' => $this->userId,
                'message' => $this->message,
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
        Log::error('AI Chat job failed after all retries', [
            'user_id' => $this->userId,
            'message' => $this->message,
            'error' => $exception->getMessage(),
        ]);
    }
}
