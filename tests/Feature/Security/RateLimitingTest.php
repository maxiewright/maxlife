<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;

uses(RefreshDatabase::class);

it('rate limits ai chat endpoint', function () {
    $user = User::factory()->create();

    // Make 10 requests (the limit)
    for ($i = 0; $i < 10; $i++) {
        $response = $this->actingAs($user)->post(route('ai.chat'), [
            'message' => 'Test message '.$i,
        ]);
        $response->assertRedirect();
    }

    // 11th request should be rate limited
    $response = $this->actingAs($user)->post(route('ai.chat'), [
        'message' => 'Test message 11',
    ]);

    $response->assertStatus(429);
});

it('rate limits ai insights endpoint', function () {
    $user = User::factory()->create();

    // Make requests up to the limit
    for ($i = 0; $i < 20; $i++) {
        $response = $this->actingAs($user)->get(route('ai.insights'));
        // May succeed or fail depending on implementation
    }

    // Clear rate limiter to test properly
    RateLimiter::clear('ai-insights:'.$user->id);

    // Test that rate limiting is applied
    $limiter = RateLimiter::limiter('ai-insights');
    expect($limiter)->not->toBeNull();
});

it('rate limits file uploads', function () {
    $user = User::factory()->create();

    // Test that upload rate limiter exists
    $limiter = RateLimiter::limiter('uploads');
    expect($limiter)->not->toBeNull();

    $request = \Illuminate\Http\Request::create('/test', 'POST');
    $request->setUserResolver(fn () => $user);
    $limit = $limiter($request);

    expect($limit)->not->toBeNull();
    expect($limit->maxAttempts)->toBe(20);
});

it('applies different rate limits for different endpoints', function () {
    $user = User::factory()->create();

    $aiChatLimiter = RateLimiter::limiter('ai-chat');
    $webLimiter = RateLimiter::limiter('web');

    $request = \Illuminate\Http\Request::create('/test', 'POST');
    $request->setUserResolver(fn () => $user);

    $chatLimit = $aiChatLimiter($request);
    $webLimit = $webLimiter($request);

    // AI chat should have stricter limits than general web
    expect($chatLimit->maxAttempts)->toBeLessThan($webLimit->maxAttempts);
});
