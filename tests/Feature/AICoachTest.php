<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use OpenAI\Laravel\Facades\OpenAI;
use OpenAI\Responses\Chat\CreateResponse;
use Tests\TestCase;

class AICoachTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Mock OpenAI facade with a default response
        OpenAI::fake([
            CreateResponse::fake([
                'choices' => [
                    [
                        'message' => [
                            'content' => 'Here is your advice.',
                            'role' => 'assistant',
                        ],
                    ],
                ],
            ]),
        ]);
    }

    public function test_can_chat_with_ai_coach(): void
    {
        $user = User::factory()->create();

        // We need to fake the response specifically for this call if we want more control,
        // but the global fake above works for simple cases.
        // However, OpenAI::fake() syntax in laravel-openai usually requires passing responses.
        // Let's rely on the fake being set up correctly.
        // Actually, the syntax for fake is passing an array of responses.

        OpenAI::fake([
            CreateResponse::fake([
                'choices' => [
                    [
                        'message' => [
                            'content' => 'Keep drinking water!',
                            'role' => 'assistant',
                        ],
                    ],
                ],
            ]),
        ]);

        $response = $this->actingAs($user)->post(route('ai.chat'), [
            'message' => 'How much water should I drink?',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('ai_chat_messages', [
            'user_id' => $user->id,
            'role' => 'user',
            'content' => 'How much water should I drink?',
        ]);

        $this->assertDatabaseHas('ai_chat_messages', [
            'user_id' => $user->id,
            'role' => 'assistant',
            'content' => 'Keep drinking water!',
        ]);
    }

    public function test_can_get_insights(): void
    {
        $user = User::factory()->create();

        OpenAI::fake([
            CreateResponse::fake([
                'choices' => [
                    [
                        'message' => [
                            'content' => 'Drink more water.',
                            'role' => 'assistant',
                        ],
                    ],
                ],
            ]),
        ]);

        $response = $this->actingAs($user)->get(route('ai.insights'));

        $response->assertOk();
        $response->assertJson(['insights' => 'Drink more water.']);
    }
}
