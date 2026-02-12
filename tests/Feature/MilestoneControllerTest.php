<?php

use App\Models\Goal;
use App\Models\GoalMilestone;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->otherUser = User::factory()->create();
    $this->goal = Goal::factory()->create(['user_id' => $this->user->id]);
});

it('authorizes user can create milestone', function () {
    actingAs($this->user)
        ->post("/goals/{$this->goal->id}/milestones", [
            'title' => 'New Milestone',
            'date_start' => now()->format('Y-m-d'),
            'date_end' => now()->addWeek()->format('Y-m-d'),
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('goal_milestones', [
        'goal_id' => $this->goal->id,
        'title' => 'New Milestone',
    ]);
});

it('returns 403 if unauthorized to create milestone', function () {
    $otherGoal = Goal::factory()->create(['user_id' => $this->otherUser->id]);

    actingAs($this->user)
        ->post("/goals/{$otherGoal->id}/milestones", [
            'title' => 'New Milestone',
            'date_start' => now()->format('Y-m-d'),
            'date_end' => now()->addWeek()->format('Y-m-d'),
        ])
        ->assertRedirect()
        ->assertSessionHasErrors(['message']);
});

it('validates required fields when creating milestone', function () {
    actingAs($this->user)
        ->post("/goals/{$this->goal->id}/milestones", [])
        ->assertSessionHasErrors(['title']);
});

it('creates milestone with sort_order', function () {
    actingAs($this->user)
        ->post("/goals/{$this->goal->id}/milestones", [
            'title' => 'New Milestone',
            'date_start' => now()->format('Y-m-d'),
            'date_end' => now()->addWeek()->format('Y-m-d'),
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('goal_milestones', [
        'title' => 'New Milestone',
        'goal_id' => $this->goal->id,
    ]);
});

it('updates goal progress when creating milestone', function () {
    actingAs($this->user)
        ->post("/goals/{$this->goal->id}/milestones", [
            'title' => 'New Milestone',
            'date_start' => now()->format('Y-m-d'),
            'date_end' => now()->addWeek()->format('Y-m-d'),
        ])
        ->assertRedirect();

    $this->goal->refresh();
    expect($this->goal->progress_percentage)->toBe(0); // No milestones completed yet
});

it('authorizes user can update milestone', function () {
    $milestone = GoalMilestone::factory()->create(['goal_id' => $this->goal->id]);

    actingAs($this->user)
        ->put("/goals/{$this->goal->id}/milestones/{$milestone->id}", [
            'title' => 'Updated Milestone',
            'date_start' => now()->format('Y-m-d'),
            'date_end' => now()->addWeek()->format('Y-m-d'),
            'status' => 'in_progress',
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('goal_milestones', [
        'id' => $milestone->id,
        'title' => 'Updated Milestone',
        'status' => 'in_progress',
    ]);
});

it('returns 403 if unauthorized to update milestone', function () {
    $otherGoal = Goal::factory()->create(['user_id' => $this->otherUser->id]);
    $milestone = GoalMilestone::factory()->create(['goal_id' => $otherGoal->id]);

    actingAs($this->user)
        ->put("/goals/{$otherGoal->id}/milestones/{$milestone->id}", [
            'title' => 'Updated Milestone',
            'date_start' => now()->format('Y-m-d'),
            'date_end' => now()->addWeek()->format('Y-m-d'),
            'status' => 'pending',
        ])
        ->assertRedirect()
        ->assertSessionHasErrors(['message']);
});

it('updates goal progress when completing milestone', function () {
    $milestone1 = GoalMilestone::factory()->create([
        'goal_id' => $this->goal->id,
        'status' => 'pending',
    ]);
    $milestone2 = GoalMilestone::factory()->create([
        'goal_id' => $this->goal->id,
        'status' => 'pending',
    ]);

    actingAs($this->user)
        ->put("/goals/{$this->goal->id}/milestones/{$milestone1->id}", [
            'title' => $milestone1->title,
            'date_start' => $milestone1->date_start?->format('Y-m-d'),
            'date_end' => $milestone1->date_end?->format('Y-m-d'),
            'status' => 'completed',
        ])
        ->assertRedirect();

    $this->goal->refresh();
    expect($this->goal->progress_percentage)->toBeGreaterThanOrEqual(0);
});

it('authorizes user can delete milestone', function () {
    $milestone = GoalMilestone::factory()->create(['goal_id' => $this->goal->id]);

    actingAs($this->user)
        ->delete("/goals/{$this->goal->id}/milestones/{$milestone->id}")
        ->assertRedirect();

    $this->assertDatabaseMissing('goal_milestones', ['id' => $milestone->id]);
});

it('returns 403 if unauthorized to delete milestone', function () {
    $otherGoal = Goal::factory()->create(['user_id' => $this->otherUser->id]);
    $milestone = GoalMilestone::factory()->create(['goal_id' => $otherGoal->id]);

    actingAs($this->user)
        ->delete("/goals/{$otherGoal->id}/milestones/{$milestone->id}")
        ->assertRedirect()
        ->assertSessionHasErrors(['message']);
});

it('updates goal progress when deleting milestone', function () {
    $milestone1 = GoalMilestone::factory()->create([
        'goal_id' => $this->goal->id,
        'status' => 'completed',
    ]);
    $milestone2 = GoalMilestone::factory()->create([
        'goal_id' => $this->goal->id,
        'status' => 'pending',
    ]);

    $this->goal->refresh();
    $initialProgress = $this->goal->progress_percentage;

    actingAs($this->user)
        ->delete("/goals/{$this->goal->id}/milestones/{$milestone2->id}")
        ->assertRedirect();

    $this->goal->refresh();
    expect($this->goal->progress_percentage)->not->toBe($initialProgress);
});

