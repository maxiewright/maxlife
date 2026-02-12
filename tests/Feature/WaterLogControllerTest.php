<?php

use App\Events\WaterLogged;
use App\Models\User;
use App\Models\WaterLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    Event::fake();
});

it('validates amount_ml when logging water', function () {
    actingAs($this->user)
        ->post('/water-logs', [])
        ->assertSessionHasErrors(['amount_ml']);
});

it('validates amount_ml is required', function () {
    actingAs($this->user)
        ->post('/water-logs', [])
        ->assertSessionHasErrors(['amount_ml']);
});

it('creates water log', function () {
    actingAs($this->user)
        ->post('/water-logs', [
            'amount_ml' => 500,
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('water_logs', [
        'user_id' => $this->user->id,
        'amount_ml' => 500,
    ]);
});

it('awards XP when logging water', function () {
    actingAs($this->user)
        ->post('/water-logs', [
            'amount_ml' => 250, // 250ml / 50 = 5 XP
        ])
        ->assertRedirect();

    $this->user->refresh();
    expect($this->user->stats->total_xp)->toBe(5);
});

it('calculates XP correctly for different amounts', function () {
    // 100ml = 2 XP (100/50 = 2)
    actingAs($this->user)
        ->post('/water-logs', ['amount_ml' => 100])
        ->assertRedirect();

    $this->user->refresh();
    expect($this->user->stats->total_xp)->toBe(2);

    // Add 500ml = 10 XP (500/50 = 10)
    actingAs($this->user)
        ->post('/water-logs', ['amount_ml' => 500])
        ->assertRedirect();

    $this->user->refresh();
    expect($this->user->stats->total_xp)->toBe(12);
});

it('dispatches WaterLogged event when logging', function () {
    actingAs($this->user)
        ->post('/water-logs', [
            'amount_ml' => 250,
        ])
        ->assertRedirect();

    Event::assertDispatched(WaterLogged::class);
});

it('handles duplicate logs for same date', function () {
    actingAs($this->user)
        ->post('/water-logs', ['amount_ml' => 250])
        ->assertRedirect();

    actingAs($this->user)
        ->post('/water-logs', ['amount_ml' => 250])
        ->assertRedirect();

    // Both logs should exist (water logs don't toggle)
    $this->assertDatabaseCount('water_logs', 2);
});

