<?php

namespace App\Services\AI;

use App\Exceptions\AIServiceException;
use App\Models\AIChatMessage;
use App\Models\User;
use App\Services\GamificationService;
use App\Services\MotivationService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use OpenAI\Laravel\Facades\OpenAI;

class AICoachService
{
    protected $gamificationService;

    protected $motivationService;

    public function __construct(GamificationService $gamificationService, MotivationService $motivationService)
    {
        $this->gamificationService = $gamificationService;
        $this->motivationService = $motivationService;
    }

    /**
     * Send a message to the AI Coach and get a response.
     */
    public function chat(User $user, string $message): AIChatMessage
    {
        try {
            // 1. Save user message
            $user->aiChatMessages()->create([
                'role' => 'user',
                'content' => $message,
            ]);

            // 2. Build context
            $context = $this->buildContext($user);

            // 3. Retrieve recent history (e.g., last 10 messages)
            $history = $user->aiChatMessages()
                ->latest()
                ->take(10)
                ->get()
                ->reverse()
                ->map(fn ($msg) => ['role' => $msg->role, 'content' => $msg->content])
                ->toArray();

            // 4. Construct messages array
            $messages = array_merge(
                [['role' => 'system', 'content' => $context]],
                $history
            );

            // 5. Call OpenAI
            $response = OpenAI::chat()->create([
                'model' => 'gpt-4o', // or gpt-3.5-turbo if cost is a concern, but 4o is better for coaching
                'messages' => $messages,
            ]);

            if (! isset($response->choices[0]->message->content)) {
                throw AIServiceException::invalidResponse();
            }

            $aiContent = $response->choices[0]->message->content;

            // 6. Save AI response
            return $user->aiChatMessages()->create([
                'role' => 'assistant',
                'content' => $aiContent,
            ]);
        } catch (\OpenAI\Exceptions\ErrorException $e) {
            Log::error('OpenAI API error', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
            ]);

            if ($e->getCode() === 429) {
                throw AIServiceException::rateLimitExceeded();
            }

            throw AIServiceException::apiCallFailed($e->getMessage(), $e);
        } catch (\Exception $e) {
            Log::error('AI Coach service error', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            throw AIServiceException::apiCallFailed($e->getMessage(), $e);
        }
    }

    /**
     * Generate daily insights for the user.
     */
    public function generateInsights(User $user): string
    {
        $today = now()->format('Y-m-d');
        $cacheKey = "ai_insights_{$user->id}_{$today}";

        return Cache::remember($cacheKey, 60 * 60 * 24, function () use ($user) {
            try {
                $context = $this->buildContext($user);
                $prompt = "Based on the user's data, provide 3 short, bulleted insights or tips for today to improve their habits and wellness. Be encouraging but analytical.";

                $response = OpenAI::chat()->create([
                    'model' => 'gpt-4o',
                    'messages' => [
                        ['role' => 'system', 'content' => $context],
                        ['role' => 'user', 'content' => $prompt],
                    ],
                ]);

                if (! isset($response->choices[0]->message->content)) {
                    throw AIServiceException::invalidResponse();
                }

                return $response->choices[0]->message->content;
            } catch (\OpenAI\Exceptions\ErrorException $e) {
                Log::error('OpenAI API error in insights generation', [
                    'user_id' => $user->id,
                    'error' => $e->getMessage(),
                    'code' => $e->getCode(),
                ]);

                if ($e->getCode() === 429) {
                    throw AIServiceException::rateLimitExceeded();
                }

                throw AIServiceException::apiCallFailed($e->getMessage(), $e);
            } catch (\Exception $e) {
                Log::error('AI Coach insights generation error', [
                    'user_id' => $user->id,
                    'error' => $e->getMessage(),
                ]);

                throw AIServiceException::apiCallFailed($e->getMessage(), $e);
            }
        });
    }

    protected function buildContext(User $user): string
    {
        $stats = $user->stats;
        $habits = $user->habits()->where('is_active', true)->get()->pluck('name')->implode(', ');
        $level = $stats->level ?? 1;
        $xp = $stats->current_xp ?? 0;

        return <<<EOT
You are Max, an intelligent, empathetic, and gamified Life Coach for the MaxLife app.
The user's name is {$user->name}.
Current Level: {$level} (XP: {$xp}).
Active Habits: {$habits}.

Your goal is to help the user build better habits, stay motivated, and achieve their goals. 
Use a supportive, slightly gamified tone (referencing XP, levels, or "powering up" occasionally).
Keep responses concise and actionable.
EOT;
    }
}
