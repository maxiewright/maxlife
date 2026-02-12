<?php

namespace App\Http\Controllers;

use App\Http\Requests\AIChatRequest;
use App\Jobs\GenerateAIInsights;
use App\Jobs\ProcessAIChat;
use App\Services\AI\AICoachService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;

class AICoachController extends Controller
{
    public function __construct(protected AICoachService $aiCoachService) {}

    public function index()
    {
        // Return view with initial chat history
        return Inertia::render('AICoach/Index', [
            'messages' => auth()->user()->aiChatMessages()->latest()->take(50)->get()->reverse()->values(),
        ]);
    }

    public function chat(AIChatRequest $request)
    {
        $validated = $request->validated();

        $user = auth()->user();

        // Use queue for async processing if QUEUE_CONNECTION is set, otherwise sync
        if (config('queue.default') !== 'sync') {
            ProcessAIChat::dispatch($user->id, $validated['message']);

            return back()->with('success', 'Your message is being processed. The AI will respond shortly.');
        }

        // Synchronous processing for development/testing
        $message = $this->aiCoachService->chat($user, $validated['message']);

        return back();
    }

    public function insights()
    {
        $user = auth()->user();

        // Check cache first
        $today = now()->format('Y-m-d');
        $cacheKey = "ai_insights_{$user->id}_{$today}";

        if (Cache::has($cacheKey)) {
            return response()->json([
                'insights' => Cache::get($cacheKey),
            ]);
        }

        // Use queue for async processing if QUEUE_CONNECTION is set, otherwise sync
        if (config('queue.default') !== 'sync') {
            GenerateAIInsights::dispatch($user->id);

            return response()->json([
                'insights' => 'Generating insights... Please refresh in a moment.',
                'pending' => true,
            ]);
        }

        // Synchronous processing for development/testing
        $insights = $this->aiCoachService->generateInsights($user);

        return response()->json(['insights' => $insights]);
    }
}
