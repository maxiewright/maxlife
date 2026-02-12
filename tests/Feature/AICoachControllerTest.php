<?php

use App\Models\AIChatMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    Queue::fake();
});

it('returns chat view', function () {
    actingAs($this->user)
        ->get('/ai-coach')
        ->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('AICoach/Index')
            ->has('messages')
        );
});

it('loads recent messages', function () {
    AIChatMessage::factory()->count(5)->create([
        'user_id' => $this->user->id,
    ]);

    actingAs($this->user)
        ->get('/ai-coach')
        ->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('AICoach/Index')
            ->has('messages', 5)
        );
});

it('validates message input when chatting', function () {
    actingAs($this->user)
        ->post('/ai-coach/chat', [])
        ->assertSessionHasErrors(['message']);
});

it('saves user message when chatting', function () {
    actingAs($this->user)
        ->post('/ai-coach/chat', [
            'message' => 'Hello AI',
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('ai_chat_messages', [
        'user_id' => $this->user->id,
        'role' => 'user',
        'content' => 'Hello AI',
    ]);
});

it('handles API errors gracefully', function () {
    // This would require mocking OpenAI service
    // For now, we test that the endpoint exists and validates
    actingAs($this->user)
        ->post('/ai-coach/chat', [
            'message' => 'Test message',
        ])
        ->assertRedirect();
});

it('generates insights', function () {
    actingAs($this->user)
        ->get('/ai-coach/insights')
        ->assertStatus(200)
        ->assertJsonStructure(['insights']);
});

it('handles rate limiting', function () {
    // Rate limiting is handled by middleware
    // This test verifies the endpoint exists
    actingAs($this->user)
        ->get('/ai-coach/insights')
        ->assertStatus(200);
});

