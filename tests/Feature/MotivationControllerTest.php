<?php

use App\Models\MotivationQuote;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
});

it('returns motivation quotes', function () {
    MotivationQuote::factory()->count(3)->create();

    actingAs($this->user)
        ->get('/motivation')
        ->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('Motivation/Index')
            ->has('quotes', 3)
            ->has('dailyQuote')
        );
});

it('returns daily quote', function () {
    MotivationQuote::factory()->count(5)->create();

    actingAs($this->user)
        ->get('/motivation')
        ->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('Motivation/Index')
            ->has('dailyQuote')
        );
});

it('toggles favorite status', function () {
    $quote = MotivationQuote::factory()->create();

    // Add to favorites
    actingAs($this->user)
        ->post("/motivation/{$quote->id}/favorite")
        ->assertRedirect();

    $this->assertDatabaseHas('user_favorite_quotes', [
        'user_id' => $this->user->id,
        'motivation_quote_id' => $quote->id,
    ]);

    // Remove from favorites
    actingAs($this->user)
        ->post("/motivation/{$quote->id}/favorite")
        ->assertRedirect();

    $this->assertDatabaseMissing('user_favorite_quotes', [
        'user_id' => $this->user->id,
        'motivation_quote_id' => $quote->id,
    ]);
});

