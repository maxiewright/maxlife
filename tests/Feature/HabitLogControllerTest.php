<?php

use App\Events\HabitCompleted;
use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->otherUser = User::factory()->create();
    Event::fake();
});

it('authorizes user can log habit', function () {
    $habit = Habit::factory()->create(['user_id' => $this->user->id, 'xp_value' => 10]);

    actingAs($this->user)
        ->post("/habits/{$habit->id}/log")
        ->assertRedirect();

    $this->assertDatabaseHas('habit_logs', [
        'habit_id' => $habit->id,
        'user_id' => $this->user->id,
    ]);
});

it('returns 403 if unauthorized to log habit', function () {
    $habit = Habit::factory()->create(['user_id' => $this->otherUser->id]);

    actingAs($this->user)
        ->post("/habits/{$habit->id}/log")
        ->assertRedirect()
        ->assertSessionHasErrors(['message']);
});

it('creates habit log with notes', function () {
    $habit = Habit::factory()->create(['user_id' => $this->user->id]);

    actingAs($this->user)
        ->post("/habits/{$habit->id}/log", [
            'notes' => 'Test notes',
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('habit_logs', [
        'habit_id' => $habit->id,
        'user_id' => $this->user->id,
        'notes' => 'Test notes',
    ]);
});

it('creates habit log', function () {
    $habit = Habit::factory()->create(['user_id' => $this->user->id]);

    actingAs($this->user)
        ->post("/habits/{$habit->id}/log")
        ->assertRedirect();

    $this->assertDatabaseHas('habit_logs', [
        'habit_id' => $habit->id,
        'user_id' => $this->user->id,
    ]);
});

it('updates habit streak when logging', function () {
    $habit = Habit::factory()->create([
        'user_id' => $this->user->id,
        'current_streak' => 0,
        'longest_streak' => 0,
    ]);

    actingAs($this->user)
        ->post("/habits/{$habit->id}/log")
        ->assertRedirect();

    $habit->refresh();
    expect($habit->current_streak)->toBe(1)
        ->and($habit->longest_streak)->toBe(1);
});

it('awards XP when logging habit', function () {
    $habit = Habit::factory()->create([
        'user_id' => $this->user->id,
        'xp_value' => 15,
    ]);

    actingAs($this->user)
        ->post("/habits/{$habit->id}/log")
        ->assertRedirect();

    $this->user->refresh();
    expect($this->user->stats->total_xp)->toBe(15);
});

it('dispatches HabitCompleted event when logging', function () {
    $habit = Habit::factory()->create(['user_id' => $this->user->id]);

    actingAs($this->user)
        ->post("/habits/{$habit->id}/log")
        ->assertRedirect();

    Event::assertDispatched(HabitCompleted::class);
});

it('handles duplicate logs for same date by toggling off', function () {
    $habit = Habit::factory()->create(['user_id' => $this->user->id]);

    // First log
    actingAs($this->user)
        ->post("/habits/{$habit->id}/log")
        ->assertRedirect();

    $this->assertDatabaseHas('habit_logs', [
        'habit_id' => $habit->id,
        'user_id' => $this->user->id,
    ]);

    // Second log (toggle off)
    actingAs($this->user)
        ->post("/habits/{$habit->id}/log")
        ->assertRedirect();

    $this->assertDatabaseMissing('habit_logs', [
        'habit_id' => $habit->id,
        'user_id' => $this->user->id,
        'logged_date' => now()->format('Y-m-d'),
    ]);
});

