<?php

use App\Events\RoutineCompleted;
use App\Models\Routine;
use App\Models\RoutineCompletion;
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

it('authorizes user can complete routine', function () {
    $routine = Routine::factory()->create(['user_id' => $this->user->id, 'xp_value' => 10]);

    actingAs($this->user)
        ->post("/routines/{$routine->id}/complete")
        ->assertRedirect();

    $this->assertDatabaseHas('routine_completions', [
        'routine_id' => $routine->id,
        'user_id' => $this->user->id,
    ]);
});

it('returns 403 if unauthorized to complete routine', function () {
    $routine = Routine::factory()->create(['user_id' => $this->otherUser->id]);

    actingAs($this->user)
        ->post("/routines/{$routine->id}/complete")
        ->assertRedirect()
        ->assertSessionHasErrors(['message']);
});

it('creates routine completion successfully', function () {
    $routine = Routine::factory()->create(['user_id' => $this->user->id]);

    actingAs($this->user)
        ->post("/routines/{$routine->id}/complete")
        ->assertRedirect()
        ->assertSessionHas('success');

    $this->assertDatabaseHas('routine_completions', [
        'routine_id' => $routine->id,
        'user_id' => $this->user->id,
    ]);
});

it('creates routine completion', function () {
    $routine = Routine::factory()->create(['user_id' => $this->user->id]);

    actingAs($this->user)
        ->post("/routines/{$routine->id}/complete")
        ->assertRedirect();

    $this->assertDatabaseHas('routine_completions', [
        'routine_id' => $routine->id,
        'user_id' => $this->user->id,
    ]);
});

it('awards XP when completing routine', function () {
    $routine = Routine::factory()->create([
        'user_id' => $this->user->id,
        'xp_value' => 20,
    ]);

    actingAs($this->user)
        ->post("/routines/{$routine->id}/complete")
        ->assertRedirect();

    $this->user->refresh();
    expect($this->user->stats->total_xp)->toBe(20);
});

it('dispatches RoutineCompleted event when completing', function () {
    $routine = Routine::factory()->create(['user_id' => $this->user->id]);

    actingAs($this->user)
        ->post("/routines/{$routine->id}/complete")
        ->assertRedirect();

    Event::assertDispatched(RoutineCompleted::class);
});

it('handles duplicate completions for same date by toggling off', function () {
    $routine = Routine::factory()->create(['user_id' => $this->user->id]);

    // First completion
    actingAs($this->user)
        ->post("/routines/{$routine->id}/complete")
        ->assertRedirect();

    $this->assertDatabaseHas('routine_completions', [
        'routine_id' => $routine->id,
        'user_id' => $this->user->id,
    ]);

    // Second completion (toggle off)
    actingAs($this->user)
        ->post("/routines/{$routine->id}/complete")
        ->assertRedirect();

    $this->assertDatabaseMissing('routine_completions', [
        'routine_id' => $routine->id,
        'user_id' => $this->user->id,
    ]);
});

