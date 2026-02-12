<?php

use App\Models\Goal;
use App\Models\GoalProtocol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->otherUser = User::factory()->create();
    $this->goal = Goal::factory()->create(['user_id' => $this->user->id]);
});

it('authorizes user can create protocol', function () {
    actingAs($this->user)
        ->post("/goals/{$this->goal->id}/protocols", [
            'title' => 'New Protocol',
            'description' => 'Protocol description',
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('goal_protocols', [
        'goal_id' => $this->goal->id,
        'title' => 'New Protocol',
    ]);
});

it('returns 403 if unauthorized to create protocol', function () {
    $otherGoal = Goal::factory()->create(['user_id' => $this->otherUser->id]);

    actingAs($this->user)
        ->post("/goals/{$otherGoal->id}/protocols", [
            'title' => 'New Protocol',
            'description' => 'Protocol description',
        ])
        ->assertRedirect()
        ->assertSessionHasErrors(['message']);
});

it('validates required fields when creating protocol', function () {
    actingAs($this->user)
        ->post("/goals/{$this->goal->id}/protocols", [])
        ->assertSessionHasErrors(['title']);
});

it('creates protocol successfully', function () {
    actingAs($this->user)
        ->post("/goals/{$this->goal->id}/protocols", [
            'title' => 'New Protocol',
            'description' => 'Protocol description',
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('goal_protocols', [
        'title' => 'New Protocol',
        'goal_id' => $this->goal->id,
    ]);
});

it('authorizes user can update protocol', function () {
    $protocol = GoalProtocol::factory()->create(['goal_id' => $this->goal->id]);

    actingAs($this->user)
        ->put("/goals/{$this->goal->id}/protocols/{$protocol->id}", [
            'title' => 'Updated Protocol',
            'description' => 'Updated description',
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('goal_protocols', [
        'id' => $protocol->id,
        'title' => 'Updated Protocol',
    ]);
});

it('returns 403 if unauthorized to update protocol', function () {
    $otherGoal = Goal::factory()->create(['user_id' => $this->otherUser->id]);
    $protocol = GoalProtocol::factory()->create(['goal_id' => $otherGoal->id]);

    actingAs($this->user)
        ->put("/goals/{$otherGoal->id}/protocols/{$protocol->id}", [
            'title' => 'Updated Protocol',
            'description' => 'Updated description',
        ])
        ->assertRedirect()
        ->assertSessionHasErrors(['message']);
});

it('authorizes user can delete protocol', function () {
    $protocol = GoalProtocol::factory()->create(['goal_id' => $this->goal->id]);

    actingAs($this->user)
        ->delete("/goals/{$this->goal->id}/protocols/{$protocol->id}")
        ->assertRedirect();

    $this->assertDatabaseMissing('goal_protocols', ['id' => $protocol->id]);
});

it('returns 403 if unauthorized to delete protocol', function () {
    $otherGoal = Goal::factory()->create(['user_id' => $this->otherUser->id]);
    $protocol = GoalProtocol::factory()->create(['goal_id' => $otherGoal->id]);

    actingAs($this->user)
        ->delete("/goals/{$otherGoal->id}/protocols/{$protocol->id}")
        ->assertRedirect()
        ->assertSessionHasErrors(['message']);
});

